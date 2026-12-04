"""Controlador LG webOS: detecta el TV, empareja y envía mensajes.

Uso:
    python lg_tv.py                 -> modo interactivo (menú)
    python lg_tv.py scan            -> solo buscar TVs en la red
    python lg_tv.py msg "Hola"      -> mostrar mensaje en el TV
    python lg_tv.py info            -> mostrar info del TV conectado
"""

import json
import sys
import time
from pathlib import Path

from pywebostv.connection import REGISTRATION_PAYLOAD, WebOSClient
from pywebostv.controls import MediaControl, SystemControl, TvControl
from pywebostv.discovery import discover

# El certificado de prueba incluido en pywebostv está en la lista negra de
# los webOS recientes ("403 blacklisted certificate"). Se elimina la firma
# para que el TV muestre el diálogo de emparejamiento normal (PROMPT).
REGISTRATION_PAYLOAD["manifest"].pop("signatures", None)
REGISTRATION_PAYLOAD["manifest"].pop("signed", None)

BASE_DIR = Path(__file__).parent
KEY_FILE = BASE_DIR / "lg_tv_key.json"
TV_IP_FILE = BASE_DIR / "tv_ip.txt"
MAX_INTENTOS = 5
ESPERA_SEG = 5


def buscar_tvs(timeout=5, retries=3):
    """Descubre TVs LG en la red local vía SSDP (UPnP)."""
    print(f"Buscando TVs en la red (hasta ~{timeout * retries}s)...")
    try:
        hosts = discover(
            "urn:schemas-upnp-org:device:MediaRenderer:1",
            keyword="LG",
            hosts=True,
            retries=retries,
            timeout=timeout,
        )
        return sorted(hosts)
    except Exception as e:
        print(f"  Error en descubrimiento: {e}")
        return []


def elegir_tv(ips):
    if len(ips) == 1:
        print(f"TV encontrado: {ips[0]}")
        return ips[0]
    print("\nTVs encontrados:")
    for i, ip in enumerate(ips, 1):
        print(f"  [{i}] {ip}")
    while True:
        try:
            idx = int(input("Elige el número: ").strip()) - 1
            if 0 <= idx < len(ips):
                return ips[idx]
        except ValueError:
            pass
        print("Opción inválida.")


def cargar_store():
    if KEY_FILE.exists():
        try:
            return json.loads(KEY_FILE.read_text())
        except json.JSONDecodeError:
            pass
    return {}


def guardar_store(store):
    KEY_FILE.write_text(json.dumps(store, indent=2))


def conectar(ip, intentos=MAX_INTENTOS):
    """Conecta y empareja con reintentos automáticos."""
    store = cargar_store()
    for intento in range(1, intentos + 1):
        print(f"\nIntento {intento}/{intentos} de conexión a {ip}...")
        client = None
        try:
            client = WebOSClient(ip, secure=True)
            client.connect()
            registrado = False
            print("  -> Si aparece un diálogo en el TV, acéptalo.")
            for estado in client.register(store, timeout=120):
                if estado == WebOSClient.PROMPTED:
                    print("  -> Acepta el emparejamiento en la pantalla del TV.")
                elif estado == WebOSClient.REGISTERED:
                    registrado = True
            if registrado:
                guardar_store(store)
                print("Conectado correctamente.")
                TV_IP_FILE.write_text(ip)
                return client, SystemControl(client), MediaControl(client), TvControl(client)
        except Exception as e:
            msg = str(e)
            print(f"  Falló: {msg}")
            low = msg.lower()
            if "timeout" in low or "refused" in low or "timed out" in low:
                print("  -> TV no responde: verifica que esté encendido y en la")
                print("     misma red (mismo WiFi/router).")
            else:
                print("  -> Verifica hora del TV y de la PC, y acepta el")
                print("     diálogo de emparejamiento en pantalla.")
            try:
                if client:
                    client.close()
            except Exception:
                pass
        if intento < intentos:
            print(f"  Reintentando en {ESPERA_SEG}s...")
            time.sleep(ESPERA_SEG)
    return None, None, None, None


def cargar_ip_guardada():
    if TV_IP_FILE.exists():
        return TV_IP_FILE.read_text().strip() or None
    return None


def menu(system, media, tv):
    while True:
        print("\n--- Control LG TV ---")
        print("1) Mostrar mensaje en el TV")
        print("2) Volumen +")
        print("3) Volumen -")
        print("4) Silenciar")
        print("5) Canal +")
        print("6) Canal -")
        print("7) Info del sistema")
        print("8) Apagar TV")
        print("0) Salir")
        op = input("Opción: ").strip()

        try:
            if op == "1":
                texto = input("Mensaje: ").strip()
                if texto:
                    system.notify(texto)
                    print("Mensaje enviado.")
            elif op == "2":
                media.volume_up()
            elif op == "3":
                media.volume_down()
            elif op == "4":
                media.mute(True)
                print("Silenciado (usa el control físico para quitarlo).")
            elif op == "5":
                tv.channel_up()
            elif op == "6":
                tv.channel_down()
            elif op == "7":
                print(system.info())
            elif op == "8":
                system.power_off()
                print("TV apagado.")
                return None
            elif op == "0":
                return None
        except Exception as e:
            print(f"Error: {e}")


def main():
    args = sys.argv[1:]

    if args and args[0] == "scan":
        ips = buscar_tvs()
        if not ips:
            print("No se encontraron TVs. Revisa que esté encendido y en la misma red.")
            return
        for ip in ips:
            print(f"- {ip}")
        return

    # Buscar TV
    ip = cargar_ip_guardada()
    if ip:
        print(f"Usando IP guardada: {ip}")
    else:
        ips = buscar_tvs()
        if not ips:
            print("No se encontraron TVs en la red.")
            ip = input("Ingresa la IP del TV manualmente (o Enter para salir): ").strip()
            if not ip:
                return
        else:
            ip = elegir_tv(ips)

    # Conectar con reintentos
    client, system, media, tv = conectar(ip)
    if not client:
        print("\nNo se pudo conectar después de varios intentos.")
        print("Revisa: TV encendido, misma red, hora sincronizada, y acepta el")
        print("diálogo de emparejamiento cuando aparezca en pantalla.")
        return

    # Modo comando directo
    if args and args[0] == "msg" and len(args) > 1:
        try:
            system.notify(" ".join(args[1:]))
            print("Mensaje enviado.")
        except Exception as e:
            print(f"Error al enviar: {e}")
        return

    if args and args[0] == "info":
        try:
            print(system.info())
        except Exception as e:
            print(f"Error: {e}")
        return

    # Menú interactivo
    menu(system, media, tv)


if __name__ == "__main__":
    main()
