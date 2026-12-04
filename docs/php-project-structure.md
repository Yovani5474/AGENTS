# Estructura del Proyecto PHP - SENATI Digital

## Directorio Raíz
```
SENATI/
├── public/                   # Archivos públicos accesibles desde web
├── src/                      # Código fuente de la aplicación
├── config/                   # Archivos de configuración
├── database/                 # Scripts y configuración de base de datos
├── resources/                # Recursos (vistas, assets, etc.)
├── storage/                  # Archivos generados (logs, uploads, cache)
├── tests/                    # Tests de la aplicación
├── vendor/                   # Dependencias de Composer
├── .env                      # Variables de entorno
├── .env.example              # Ejemplo de variables de entorno
├── .gitignore                # Archivos a ignorar en Git
├── composer.json             # Dependencias de Composer
├── composer.lock             # Lock file de dependencias
├── index.php                 # Punto de entrada principal
├── .htaccess                 # Configuración de Apache
└── readme.md                 # Documentación principal
```

## Directorio Public

```
public/
├── index.php                 # Punto de entrada público
├── .htaccess                 # Rewrite rules
├── assets/                   # Assets públicos (CSS, JS, imágenes)
│   ├── css/
│   │   ├── app.css
│   │   └── main.css
│   ├── js/
│   │   ├── app.js
│   │   └── main.js
│   ├── images/
│   │   ├── logo.png
│   │   └── favicon.ico
│   └── fonts/
├── uploads/                  # Archivos subidos públicamente
│   ├── documents/
│   └── images/
└── storage/                  # Archivos storage públicos (simlink)
```

## Directorio Src

```
src/
├── Controllers/              # Controladores
│   ├── AuthController.php
│   ├── StudentController.php
│   ├── CommunicationController.php
│   ├── AppointmentController.php
│   ├── DocumentController.php
│   ├── AlertController.php
│   ├── ReportController.php
│   ├── UserController.php
│   ├── AdminController.php
│   └── DashboardController.php
├── Models/                   # Modelos de base de datos
│   ├── User.php
│   ├── Student.php
│   ├── Communication.php
│   ├── Appointment.php
│   ├── Document.php
│   ├── Career.php
│   ├── Alert.php
│   ├── AuditLog.php
│   └── BaseModel.php
├── Views/                    # Vistas (plantillas)
│   ├── layouts/
│   │   ├── main.php
│   │   ├── auth.php
│   │   └── admin.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/
│   │   ├── index.php
│   │   └── alerts.php
│   ├── students/
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── show.php
│   ├── communications/
│   │   ├── call-center.php
│   │   └── history.php
│   ├── reports/
│   │   ├── dashboard.php
│   │   └── conversion.php
│   ├── admin/
│   │   ├── users.php
│   │   ├── settings.php
│   │   └── audit-logs.php
│   └── partials/
│       ├── header.php
│       ├── sidebar.php
│       ├── footer.php
│       └── alerts.php
├── Services/                 # Servicios de lógica de negocio
│   ├── AuthService.php
│   ├── StudentService.php
│   ├── CommunicationService.php
│   ├── DNIService.php
│   ├── TwilioService.php
│   ├── WhatsAppService.php
│   ├── EmailService.php
│   ├── AlertService.php
│   └── ReportService.php
├── Middleware/               # Middleware
│   ├── AuthMiddleware.php
│   ├── RoleMiddleware.php
│   ├── GuestMiddleware.php
│   ├── CsrfMiddleware.php
│   ├── RateLimitMiddleware.php
│   └── LoggingMiddleware.php
├── Routes/                   # Rutas
│   ├── web.php
│   └── api.php
├── Helpers/                  # Funciones helper
│   ├── functions.php
│   ├── Response.php
│   ├── Validator.php
│   └── FileHelper.php
├── Database/                 # Configuración de base de datos
│   ├── Connection.php
│   ├── QueryBuilder.php
│   └── Migrations/
├── Config/                   # Configuración de la aplicación
│   ├── app.php
│   ├── database.php
│   ├── mail.php
│   └── services.php
└── App.php                   # Clase principal de la aplicación
```

## Directorio Config

```
config/
├── app.php                  # Configuración general
├── database.php              # Configuración de base de datos
├── mail.php                  # Configuración de email
├── session.php               # Configuración de sesiones
├── cache.php                 # Configuración de cache
└── services.php              # Configuración de servicios externos
```

## Directorio Database

```
database/
├── migrations/               # Migraciones de base de datos
│   ├── 001_create_users_table.php
│   ├── 002_create_students_table.php
│   ├── 003_create_communications_table.php
│   └── ...
├── seeds/                    # Datos iniciales
│   ├── UserSeeder.php
│   ├── CareerSeeder.php
│   ├── LocationSeeder.php
│   └── ScheduleSeeder.php
└── schema/                   # Esquemas SQL
    ├── create_tables.sql
    └── indexes.sql
```

## Directorio Resources

```
resources/
├── views/                    # Vistas ( Blade-like si se usa template engine)
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── students/
│   └── admin/
├── lang/                     # Archivos de idioma
│   ├── es/
│   │   ├── auth.php
│   │   ├── validation.php
│   │   └── messages.php
│   └── en/
└── assets/                   # Assets para compilación
    ├── css/
    ├── js/
    └── sass/
```

## Directorio Storage

```
storage/
├── app/                      # Archivos de la aplicación
├── framework/                # Archivos del framework
├── logs/                     # Logs de la aplicación
│   ├── app.log
│   └── error.log
├── cache/                    # Archivos de cache
├── sessions/                 # Archivos de sesión
└── uploads/                  # Archivos subidos
    ├── documents/
    └── images/
```

## Directorio Tests

```
tests/
├── Unit/                     # Tests unitarios
│   ├── UserTest.php
│   ├── StudentTest.php
│   └── ...
├── Feature/                  # Tests de características
│   ├── AuthTest.php
│   ├── StudentManagementTest.php
│   └── ...
└── bootstrap.php             # Bootstrap de tests
```

## Archivos de Configuración

### composer.json
```json
{
    "name": "senati/digital",
    "description": "Sistema de gestión de estudiantes SENATI",
    "type": "project",
    "require": {
        "php": ">=8.1",
        "ext-pdo": "*",
        "ext-pdo_mysql": "*",
        "ext-json": "*",
        "ext-mbstring": "*",
        "ext-openssl": "*",
        "vlucas/phpdotenv": "^5.5",
        "phpmailer/phpmailer": "^6.8",
        "twilio/sdk": "^8.0",
        "firebase/php-jwt": "^6.10"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0",
        "mockery/mockery": "^1.5"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/",
            "Config\\": "config/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\": "tests/"
        }
    }
}
```

### .env.example
```env
# App
APP_NAME=SENATI Digital
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_HOST=localhost
DB_PORT=3306
DB_NAME=senati_db
DB_USER=root
DB_PASSWORD=

# Mail
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@senati.edu.pe
MAIL_FROM_NAME=SENATI Digital

# Twilio
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_PHONE_NUMBER=your_phone_number

# WhatsApp
WHATSAPP_API_KEY=your_whatsapp_api_key
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id

# DNI API
DNI_API_URL=https://api.peru.com
DNI_API_KEY=your_dni_api_key

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Cache
CACHE_DRIVER=file

# JWT
JWT_SECRET=your_secret_key_here
JWT_EXPIRES_IN=86400
```

### public/.htaccess
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirigir todas las solicitudes a index.php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php [QSA,L]
</IfModule>

# Proteger archivos sensibles
<FilesMatch "\.(env|log|sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Configuración de seguridad
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

### public/index.php
```php
<?php

// Cargar autoload de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Iniciar sesión
session_start();

// Incluir rutas
require_once __DIR__ . '/../src/Routes/web.php';

// Manejar errores
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === 'true');
```

### src/App.php
```php
<?php

namespace App;

class App
{
    protected static $instance;
    
    protected $config;
    protected $db;
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function __construct()
    {
        $this->loadConfig();
        $this->connectDatabase();
    }
    
    protected function loadConfig()
    {
        // Cargar configuración desde config/
    }
    
    protected function connectDatabase()
    {
        // Conectar a base de datos
    }
    
    public function run()
    {
        // Ejecutar la aplicación
    }
}
```

## Flujo de Desarrollo PHP

1. **Instalar dependencias**
   ```bash
   composer install
   ```

2. **Configurar entorno**
   ```bash
   cp .env.example .env
   # Editar .env con tus credenciales
   ```

3. **Crear base de datos**
   ```bash
   mysql -u root -p
   CREATE DATABASE senati_db;
   ```

4. **Ejecutar migraciones**
   ```bash
   php database/migrations/migrate.php
   ```

5. **Ejecutar seeds**
   ```bash
   php database/seeds/seed.php
   ```

6. **Iniciar servidor de desarrollo**
   ```bash
   php -S localhost:8000 -t public
   ```

## Tecnologías PHP Sugeridas

### Core
- **PHP**: 8.1 o superior
- **Composer**: Gestión de dependencias
- **PDO**: Conexión a base de datos

### Librerías
- **vlucas/phpdotenv**: Variables de entorno
- **phpmailer/phpmailer**: Envío de emails
- **twilio/sdk**: Integración telefónica
- **firebase/php-jwt**: Autenticación JWT
- **phpunit/phpunit**: Testing

### Opcionales
- **Twig**: Template engine para vistas
- **Monolog**: Logging avanzado
- **Guzzle**: Cliente HTTP
- **Symfony Components**: Componentes individuales de Symfony

### Servidor Web
- **Apache**: Con mod_rewrite
- **Nginx**: Con PHP-FPM
- **PHP Built-in Server**: Para desarrollo

## Próximos Pasos

1. Crear archivos de configuración
2. Implementar sistema de rutas
3. Crear modelos de base de datos
4. Implementar controladores
5. Crear vistas
6. Integrar servicios externos
7. Implementar autenticación
8. Testing
