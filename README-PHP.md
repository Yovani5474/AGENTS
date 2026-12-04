# SENATI Digital - Versión PHP

Sistema de gestión de estudiantes de SENATI desarrollado en PHP.

## Requisitos

- PHP 8.1+
- MySQL/MariaDB 5.7+
- Composer

## Instalación Rápida

1. **Instalar dependencias**
```bash
composer install
```

2. **Configurar entorno**
```bash
cp .env.example .env
# Editar .env con tus credenciales de base de datos
```

3. **Crear base de datos**
```sql
CREATE DATABASE senati_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. **Ejecutar script SQL**
```bash
mysql -u root -p senati_db < database/schema/create_tables.sql
mysql -u root -p senati_db < database/seeds/seed.sql
```

5. **Iniciar servidor**
```bash
php -S localhost:8000 -t public
```

6. **Acceder**
- URL: http://localhost:8000
- Login: admin / password

## Estructura de Archivos

```
SENATI/
├── public/              # Archivos públicos
│   ├── index.php       # Punto de entrada
│   └── assets/         # CSS, JS, imágenes
├── src/                # Código fuente
│   ├── Controllers/    # Controladores
│   ├── Models/         # Modelos
│   ├── Views/          # Vistas
│   ├── Services/       # Servicios
│   ├── Routes/         # Rutas
│   └── Helpers/        # Funciones helper
├── config/             # Configuración
├── database/           # Scripts SQL
├── storage/            # Logs, cache, uploads
└── .env                # Variables de entorno
```

## Funcionalidades Implementadas

- ✅ Sistema de autenticación
- ✅ Dashboard con KPIs
- ✅ Gestión de estudiantes (CRUD)
- ✅ Formulario con validación
- ✅ Calificación obligatoria (1-5)
- ✅ Sistema de alertas
- ✅ Rutas dinámicas
- ✅ Protección CSRF

## Rutas Disponibles

- `/` - Página de inicio
- `/login` - Login
- `/logout` - Logout
- `/dashboard` - Dashboard principal
- `/students` - Lista de estudiantes
- `/students/create` - Crear estudiante
- `/students/{id}` - Ver detalle de estudiante

## Credenciales por Defecto

- **Usuario**: admin
- **Contraseña**: password

⚠️ **IMPORTANTE**: Cambia la contraseña después del primer login.

## Documentación

- [Guía de Instalación Detallada](docs/installation-guide-php.md)
- [Estructura del Proyecto PHP](docs/php-project-structure.md)
- [Esquema de Base de Datos](docs/database-schema.md)
- [Diseño de Interfaz](docs/ui-design.md)
- [Documentación Principal](readme.md)
- [Panel de Administración](readme-admin.md)

## Próximos Pasos

1. Implementar autocompletado de DNI
2. Integrar Twilio para llamadas
3. Integrar WhatsApp API
4. Implementar sistema de reportes
5. Agregar más validaciones
6. Implementar roles y permisos
7. Agregar sistema de archivos
8. Implementar dashboard avanzado

## Soporte

Para más información, consulta la documentación en la carpeta `docs/`.
