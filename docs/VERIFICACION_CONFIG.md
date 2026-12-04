# Configuración de Verificación de Correo y SMS

Este sistema incluye validación y verificación real de correo electrónico y número de celular para asegurar que los datos de los estudiantes sean válidos y los asesores puedan contactarlos.

## 📧 Configuración de Email (PHPMailer)

### Paso 1: Configurar Gmail para envío de emails

1. Ve a tu cuenta de Google: https://myaccount.google.com/
2. Activar la verificación en dos pasos si no está activa
3. Generar una contraseña de aplicación:
   - Ve a: https://myaccount.google.com/apppasswords
   - Selecciona "Correo" y "Otro (nombre personalizado)"
   - Asigna un nombre como "SENATI Digital"
   - Copia la contraseña generada (formato: xxxx xxxx xxxx xxxx)

### Paso 2: Actualizar archivo .env

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_correo@gmail.com
MAIL_PASSWORD=la_contraseña_de_aplicación_generada
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@senati.edu.pe
MAIL_FROM_NAME="SENATI Digital"
```

### Paso 3: Verificar que PHPMailer está instalado

El proyecto ya incluye PHPMailer en composer.json. Si no está instalado:

```bash
C:\xampp\php\php.exe composer.phar require phpmailer/phpmailer
```

## 📱 Configuración de SMS (Twilio)

### Paso 1: Crear cuenta en Twilio

1. Regístrate en: https://www.twilio.com/
2. Verifica tu cuenta con un número de celular real
3. Ve al dashboard de Twilio

### Paso 2: Obtener credenciales

1. En el dashboard, busca:
   - Account SID
   - Auth Token
2. Compra o usa un número de teléfono peruano:
   - Busca números con el código +51 (Perú)
   - El número debe tener el formato: +51 9XX XXX XXX

### Paso 3: Actualizar archivo .env

```env
TWILIO_ACCOUNT_SID=tu_account_sid
TWILIO_AUTH_TOKEN=tu_auth_token
TWILIO_PHONE_NUMBER=+51912345678
```

### Paso 4: Verificar que Twilio SDK está instalado

El proyecto ya incluye Twilio SDK en composer.json. Si no está instalado:

```bash
C:\xampp\php\php.exe composer.phar require twilio/sdk
```

## 🔒 Validaciones Implementadas

### Validación de Correo Electrónico

✅ **Formato válido**: Verifica que el email tenga formato válido
✅ **Dominio MX**: Verifica que el dominio tenga registros MX (correo real)
✅ **Dominios temporales**: Bloquea dominios de correos temporales:
- tempmail.com
- guerrillamail.com
- mailinator.com
- 10minutemail.com
- throwawaymail.com
- fakeinbox.com

### Validación de Número de Celular

✅ **Formato Perú**: 9 dígitos, empieza con 9
✅ **Operadoras válidas**: Solo acepta rangos de operadoras peruanas:
- **Claro**: 930-939, 950-959, 980-989
- **Movistar**: 990-999, 910-919, 940-949
- **Entel**: 970-979, 920-929
- **Bitel**: 960-969
✅ **Números inválidos**: Bloquea números de prueba conocidos

## 📋 Flujo de Verificación

1. **Registro**: Usuario ingresa datos
2. **Validación**: Sistema valida formato y veracidad
3. **Envío de códigos**:
   - Email: Código de 6 dígitos enviado al correo
   - SMS: Código de 6 dígitos enviado al celular
4. **Verificación**: Usuario ingresa ambos códigos
5. **Activación**: Cuenta se activa solo después de verificar ambos

## 🛠️ Modo Desarrollo

Si no configuras PHPMailer o Twilio, el sistema funcionará en modo desarrollo:

- Los códigos se guardarán en: `storage/logs/app.log`
- Puedes ver los códigos con: `cat storage/logs/app.log`
- Útil para pruebas sin gastar créditos

## 💰 Costos

### PHPMailer (Gmail)
- **Gratis**: Usa tu cuenta de Gmail
- Límite: 500 emails por día (Gmail)

### Twilio SMS
- **Costo**: ~$0.05 USD por SMS a Perú
- Plan gratuito incluye créditos iniciales
- Puedes configurar límites de gasto

## 🔍 Verificar Logs

Para ver los códigos en modo desarrollo:

```bash
tail -f storage/logs/app.log
```

O abrir el archivo directamente:
```
storage/logs/app.log
```

## ⚠️ Notas Importantes

1. **Para producción**: DEBES configurar PHPMailer y Twilio
2. **Seguridad**: Nunca commits el archivo .env con credenciales reales
3. **Pruebas**: Usa el modo desarrollo primero
4. **Límites**: Configura límites en Twilio para evitar gastos excesivos
5. **Privacidad**: Los datos de contacto se usan solo para contacto por asesores
