# Sistema de Verificación de Correo y Celular

## 🎯 Objetivo

Garantizar que los correos electrónicos y números de celular proporcionados por los estudiantes sean **reales y válidos**, permitiendo que los asesores de SENATI puedan contactarlos efectivamente.

## ✅ Funcionalidades Implementadas

### 1. Validación de Correo Electrónico

**Validaciones realizadas:**
- ✅ Formato de email válido (RFC 5322)
- ✅ Verificación de dominio MX (el dominio existe y puede recibir emails)
- ✅ Bloqueo de dominios de correos temporales
- ✅ Envío de código de verificación real por email

**Dominios temporales bloqueados:**
- tempmail.com
- guerrillamail.com
- mailinator.com
- 10minutemail.com
- throwawaymail.com
- fakeinbox.com

### 2. Validación de Número de Celular

**Validaciones realizadas:**
- ✅ Formato peruano (9 dígitos, empieza con 9)
- ✅ Verificación de operadora peruana válida
- ✅ Bloqueo de números de prueba o inválidos
- ✅ Envío de código de verificación real por SMS

**Operadoras peruanas aceptadas:**
- **Claro**: 930-939, 950-959, 980-989
- **Movistar**: 990-999, 910-919, 940-949
- **Entel**: 970-979, 920-929
- **Bitel**: 960-969

### 3. Flujo de Verificación

```
Registro → Validación → Envío de Códigos → Verificación → Activación
```

**Paso 1: Registro**
- Usuario completa el formulario de registro
- Sistema valida formato y veracidad de datos

**Paso 2: Envío de Códigos**
- Email: Código de 6 dígitos enviado al correo
- SMS: Código de 6 dígitos enviado al celular
- Códigos expiran en 24 horas

**Paso 3: Verificación**
- Usuario ingresa ambos códigos
- Sistema verifica que coincidan

**Paso 4: Activación**
- Cuenta se activa
- Usuario puede acceder al formulario de estudiantes

### 4. Funcionalidades Adicionales

**Reenvío de Códigos:**
- Botón para reenviar códigos si no llegaron
- Genera nuevos códigos
- Actualiza fecha de expiración

**Logs de Desarrollo:**
- Si PHPMailer/Twilio no están configurados
- Códigos se guardan en `storage/logs/app.log`
- Útil para pruebas sin gastos

## 🔧 Configuración

### Configuración de Email (Gmail + PHPMailer)

1. **Generar contraseña de aplicación Gmail:**
   - https://myaccount.google.com/apppasswords
   - Nombre: "SENATI Digital"
   - Copia la contraseña generada

2. **Actualizar .env:**
   ```env
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=tu_correo@gmail.com
   MAIL_PASSWORD=la_contraseña_de_aplicación
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@senati.edu.pe
   MAIL_FROM_NAME="SENATI Digital"
   ```

### Configuración de SMS (Twilio)

1. **Crear cuenta Twilio:**
   - https://www.twilio.com/
   - Verificar cuenta con celular real

2. **Obtener credenciales:**
   - Account SID
   - Auth Token
   - Número de teléfono peruano (+51 9XX XXX XXX)

3. **Actualizar .env:**
   ```env
   TWILIO_ACCOUNT_SID=tu_account_sid
   TWILIO_AUTH_TOKEN=tu_auth_token
   TWILIO_PHONE_NUMBER=+51912345678
   ```

## 📊 Ejemplo de Uso

### Registro Exitoso

1. Usuario va a `/register`
2. Ingresa: `juan.perez@gmail.com` y `987654321`
3. Sistema valida:
   - Email: ✅ Formato válido, ✅ Dominio MX existe, ✅ No es temporal
   - Celular: ✅ Formato Perú, ✅ Operadora Claro válida
4. Sistema envía:
   - Email: "Tu código es 123456"
   - SMS: "SENATI: Tu código es 789012"
5. Usuario ingresa códigos en `/verify`
6. Cuenta activada ✅

### Registro Rechazado

**Email temporal:**
```
❌ usuario@tempmail.com
Error: No se permiten correos temporales
```

**Celular inválido:**
```
❌ 812345678
Error: Debe empezar con 9 (formato Perú)
```

**Celular de operadora no peruana:**
```
❌ 900000000
Error: El número no pertenece a una operadora peruana válida
```

## 🛡️ Seguridad

- ✅ Códigos de 6 dígitos aleatorios
- ✅ Expiración en 24 horas
- ✅ Tokens CSRF en todos los formularios
- ✅ Hash de contraseñas con bcrypt
- ✅ Validación de formato antes de enviar
- ✅ Verificación de dominio MX
- ✅ Bloqueo de dominios temporales

## 💰 Costos Estimados

**Email (Gmail):**
- Gratis (usando tu cuenta Gmail)
- Límite: 500 emails por día

**SMS (Twilio):**
- ~$0.05 USD por SMS a Perú
- Plan gratuito incluye créditos iniciales
- Puedes configurar límites de gasto

## 📝 Notas para Desarrolladores

### Modo Desarrollo

Si no configuras PHPMailer/Twilio:
- Sistema funciona en modo desarrollo
- Códigos se guardan en logs
- Útil para pruebas sin gastos

### Verificar Logs

```bash
# Windows
type storage\logs\app.log

# Ver en tiempo real
Get-Content storage\logs\app.log -Wait
```

### Probar Validaciones

**Email válido:**
- `usuario@gmail.com` ✅
- `test@outlook.com` ✅

**Email inválido:**
- `usuario@tempmail.com` ❌
- `test@nonexistentdomain.abc` ❌

**Celular válido:**
- `987654321` (Claro) ✅
- `991234567` (Movistar) ✅
- `970123456` (Entel) ✅
- `960123456` (Bitel) ✅

**Celular inválido:**
- `812345678` (no empieza con 9) ❌
- `900000000` (inválido) ❌
- `950000000` (no es operadora peruana) ❌

## 🚀 Próximos Pasos

1. Configurar PHPMailer con Gmail
2. Configurar Twilio con número peruano
3. Probar envío real de emails
4. Probar envío real de SMS
5. Verificar que códigos llegan correctamente
6. Documentar proceso para estudiantes
