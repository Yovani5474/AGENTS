# Guía de Instalación - SENATI Digital (PHP)

## Requisitos Previos

- **PHP**: 8.1 o superior
- **MySQL/MariaDB**: 5.7 o superior
- **Composer**: Gestor de dependencias de PHP
- **Servidor Web**: Apache o Nginx (opcional, PHP tiene servidor integrado)
- **Git**: Para clonar el repositorio (opcional)

## Pasos de Instalación

### 1. Clonar o Descargar el Proyecto

```bash
# Si usas Git
git clone <url-del-repositorio>
cd SENATI

# O simplemente copia los archivos a tu directorio
```

### 2. Instalar Dependencias con Composer

```bash
composer install
```

Esto instalará las librerías necesarias:
- vlucas/phpdotenv - Variables de entorno
- phpmailer/phpmailer - Envío de emails
- twilio/sdk - Integración telefónica
- firebase/php-jwt - Autenticación JWT

### 3. Configurar Variables de Entorno

```bash
# Copiar el archivo de ejemplo
cp .env.example .env

# Editar el archivo .env con tu editor favorito
# En Windows: notepad .env
# En Linux/Mac: nano .env
```

**Configuración mínima requerida:**

```env
# Database
DB_HOST=localhost
DB_PORT=3306
DB_NAME=senati_db
DB_USER=root
DB_PASSWORD=tu_contraseña

# App
APP_NAME=SENATI Digital
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

# JWT
JWT_SECRET=genera_una_clave_secreta_aqui_muy_larga_y_segura
```

### 4. Crear Base de Datos

#### Opción A: Usando MySQL Command Line

```bash
mysql -u root -p
```

Dentro de MySQL:
```sql
CREATE DATABASE senati_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### Opción B: Usando phpMyAdmin

1. Abre phpMyAdmin en tu navegador
2. Crea una nueva base de datos llamada `senati_db`
3. Asegúrate de usar `utf8mb4_unicode_ci` como collation

#### Opción C: Usando MySQL Workbench

1. Abre MySQL Workbench
2. Crea una nueva conexión a tu servidor MySQL
3. Ejecuta: `CREATE DATABASE senati_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

### 5. Ejecutar Script de Base de Datos

El archivo `docs/database-schema.md` contiene todo el esquema SQL. Puedes ejecutarlo de varias formas:

#### Opción A: Usando MySQL Command Line

```bash
mysql -u root -p senati_db < database/schema/create_tables.sql
```

**Nota:** Necesitas crear el archivo `database/schema/create_tables.sql` con el contenido del esquema.

#### Opción B: Usando phpMyAdmin

1. Abre phpMyAdmin
2. Selecciona la base de datos `senati_db`
3. Ve a la pestaña "SQL"
4. Copia y pega el esquema SQL desde `docs/database-schema.md`
5. Haz clic en "Ejecutar"

#### Opción C: Usando migraciones (si se implementan)

```bash
php database/migrate.php
```

### 6. Ejecutar Seeds (Datos Iniciales)

```bash
# Si tienes script de seeds
php database/seed.php
```

O manualmente ejecuta las consultas INSERT del archivo `docs/database-schema.md`.

### 7. Crear Usuario Administrador

```sql
INSERT INTO users (username, email, password_hash, full_name, role, status) 
VALUES (
    'admin',
    'admin@senati.edu.pe',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'Administrador',
    'super_admin',
    'active'
);
```

**Nota:** El password por defecto es `password`. Cámbialo inmediatamente después del primer login.

### 8. Configurar Permisos de Directorios

En Linux/Mac:
```bash
chmod -R 755 storage/
chmod -R 755 public/uploads/
```

En Windows (generalmente no es necesario, pero verifica):
- Asegúrate de que PHP tenga permisos de escritura en `storage/` y `public/uploads/`

### 9. Iniciar Servidor de Desarrollo

#### Opción A: Servidor Integrado de PHP (Recomendado para Desarrollo)

```bash
php -S localhost:8000 -t public
```

La aplicación estará disponible en: http://localhost:8000

#### Opción B: Apache

1. Configura un VirtualHost en Apache apuntando al directorio `public/`
2. Asegúrate de que `mod_rewrite` esté habilitado
3. Reinicia Apache

#### Opción C: Nginx

Configura un bloque server en Nginx:
```nginx
server {
    listen 80;
    server_name localhost;
    root /ruta/a/SENATI/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 10. Acceder a la Aplicación

1. Abre tu navegador
2. Ve a: http://localhost:8000
3. Verás la página de inicio
4. Haz clic en "Iniciar Sesión"
5. Ingresa las credenciales del usuario administrador creado en el paso 7

## Verificación de Instalación

### Verificar PHP

```bash
php -v
```

Debería mostrar PHP 8.1 o superior.

### Verificar Composer

```bash
composer --version
```

### Verificar Conexión a Base de Datos

Crea un archivo `test_db.php`:
```php
<?php
require_once 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $pdo = new PDO(
        "mysql:host=" . getenv('DB_HOST') . ";dbname=" . getenv('DB_NAME'),
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );
    echo "Conexión exitosa a la base de datos";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
```

Ejecuta:
```bash
php test_db.php
```

### Verificar que el Servidor Funciona

```bash
php -S localhost:8000 -t public
```

Abre http://localhost:8000 en tu navegador.

## Solución de Problemas Comunes

### Error: "Class 'Dotenv\Dotenv' not found"

**Solución:**
```bash
composer install
```

### Error: "Connection refused" al conectar a MySQL

**Solución:**
- Verifica que MySQL esté corriendo
- Verifica que el puerto sea correcto (default: 3306)
- Verifica las credenciales en `.env`

### Error: "404 Not Found"

**Solución:**
- Verifica que `.htaccess` esté en el directorio `public/`
- Verifica que `mod_rewrite` esté habilitado en Apache
- Si usas PHP built-in server, este debería funcionar sin problemas

### Error: "Permission denied" en storage/

**Solución:**
```bash
chmod -R 755 storage/
chmod -R 755 public/uploads/
```

### Error: CSRF Token inválido

**Solución:**
- Asegúrate de que `csrf_field()` esté en todos los formularios POST
- Verifica que las sesiones estén funcionando correctamente

## Configuración Adicional

### Configurar Email (SMTP)

Edita `.env`:
```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_contraseña_app
MAIL_ENCRYPTION=tls
```

**Nota para Gmail:** Necesitas generar una "App Password" en tu cuenta de Google.

### Configurar Twilio

Edita `.env`:
```env
TWILIO_ACCOUNT_SID=tu_account_sid
TWILIO_AUTH_TOKEN=tu_auth_token
TWILIO_PHONE_NUMBER=tu_numero_twilio
```

Obtén estas credenciales en https://www.twilio.com/console

### Configurar API de DNI

Edita `.env`:
```env
DNI_API_URL=https://api.peru.com
DNI_API_KEY=tu_api_key
```

## Desarrollo vs Producción

### Desarrollo (.env)
```env
APP_ENV=development
APP_DEBUG=true
```

### Producción (.env)
```env
APP_ENV=production
APP_DEBUG=false
```

**IMPORTANTE:** En producción, cambia el `JWT_SECRET` a una clave muy larga y segura.

## Actualización del Proyecto

```bash
# Pull de cambios (si usas Git)
git pull origin main

# Actualizar dependencias
composer update

# Ejecutar nuevas migraciones
php database/migrate.php

# Limpiar cache
rm -rf storage/cache/*
```

## Seguridad Adicional

1. **Cambiar contraseña del admin inmediatamente**
2. **Usar HTTPS en producción**
3. **Restringir acceso por IP** (si es necesario)
4. **Habilitar 2FA** (cuando se implemente)
5. **Mantener PHP y dependencias actualizadas**
6. **Usar contraseñas fuertes para la base de datos**
7. **No commitear el archivo .env**
8. **Usar diferentes credenciales para desarrollo y producción**

## Próximos Pasos

Una vez instalado:

1. ✅ Probar el login con el usuario admin
2. ✅ Crear un estudiante de prueba
3. ✅ Verificar que las alertas funcionen
4. ✅ Configurar las integraciones (Twilio, WhatsApp, Email)
5. ✅ Personalizar el diseño
6. ✅ Agregar más funcionalidades según el roadmap

## Soporte

Si encuentras problemas:

1. Revisa los logs en `storage/logs/app.log`
2. Verifica que todos los requisitos estén instalados
3. Revisa la configuración en `.env`
4. Consulta la documentación en `docs/`
