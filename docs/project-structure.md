# Estructura del Proyecto - SENATI Digital

## Directorio Raíz
```
SENATI/
├── frontend/                 # Aplicación frontend (React/Vue/Next.js)
├── backend/                  # Aplicación backend (Node.js/Python)
├── database/                 # Scripts y configuración de base de datos
├── docs/                     # Documentación del proyecto
├── assets/                   # Recursos estáticos (imágenes, logos, etc.)
├── .env.example              # Ejemplo de variables de entorno
├── .gitignore                # Archivos a ignorar en Git
├── docker-compose.yml        # Configuración Docker (opcional)
├── package.json              # Dependencias del proyecto (Node.js)
├── requirements.txt          # Dependencias del proyecto (Python)
└── readme.md                 # Documentación principal
```

## Frontend

```
frontend/
├── public/                   # Archivos estáticos públicos
│   ├── index.html            # HTML principal
│   ├── favicon.ico           # Favicon
│   ├── logo.png              # Logo de SENATI
│   └── manifest.json         # Manifiesto PWA (opcional)
├── src/
│   ├── components/           # Componentes reutilizables
│   │   ├── common/           # Componentes comunes
│   │   │   ├── Button.jsx
│   │   │   ├── Input.jsx
│   │   │   ├── Modal.jsx
│   │   │   ├── Alert.jsx
│   │   │   ├── Table.jsx
│   │   │   └── Card.jsx
│   │   ├── layout/           # Componentes de layout
│   │   │   ├── Header.jsx
│   │   │   ├── Sidebar.jsx
│   │   │   ├── Footer.jsx
│   │   │   └── Layout.jsx
│   │   ├── forms/            # Componentes de formularios
│   │   │   ├── StudentForm.jsx
│   │   │   ├── LoginForm.jsx
│   │   │   ├── SearchForm.jsx
│   │   │   └── FilterForm.jsx
│   │   ├── dashboard/        # Componentes de dashboard
│   │   │   ├── KPICard.jsx
│   │   │   ├── ChartCard.jsx
│   │   │   ├── AlertPanel.jsx
│   │   │   └── QuickActions.jsx
│   │   └── students/         # Componentes específicos de estudiantes
│   │       ├── StudentCard.jsx
│   │       ├── StudentList.jsx
│   │       ├── StudentDetail.jsx
│   │       └── StatusBadge.jsx
│   ├── pages/               # Páginas de la aplicación
│   │   ├── Home.jsx          # Página de inicio
│   │   ├── Login.jsx         # Página de login
│   │   ├── Dashboard.jsx     # Dashboard principal
│   │   ├── Students/         # Páginas de estudiantes
│   │   │   ├── StudentList.jsx
│   │   │   ├── StudentForm.jsx
│   │   │   └── StudentDetail.jsx
│   │   ├── Communications/   # Páginas de comunicaciones
│   │   │   ├── CallCenter.jsx
│   │   │   ├── WhatsApp.jsx
│   │   │   └── Email.jsx
│   │   ├── Reports/          # Páginas de reportes
│   │   │   ├── DashboardReports.jsx
│   │   │   ├── StudentReports.jsx
│   │   │   └── ConversionReports.jsx
│   │   ├── Settings/         # Páginas de configuración
│   │   │   ├── GeneralSettings.jsx
│   │   │   ├── UserSettings.jsx
│   │   │   └── SystemSettings.jsx
│   │   └── Admin/            # Páginas de administración
│   │       ├── UserManagement.jsx
│   │       ├── RoleManagement.jsx
│   │       └── AuditLogs.jsx
│   ├── services/             # Servicios API
│   │   ├── api.js            # Configuración base de API
│   │   ├── authService.js    # Servicio de autenticación
│   │   ├── studentService.js # Servicio de estudiantes
│   │   ├── communicationService.js # Servicio de comunicaciones
│   │   ├── alertService.js   # Servicio de alertas
│   │   └── reportService.js  # Servicio de reportes
│   ├── utils/                # Utilidades y helpers
│   │   ├── validation.js     # Funciones de validación
│   │   ├── formatting.js     # Funciones de formato
│   │   ├── constants.js      # Constantes de la aplicación
│   │   ├── helpers.js        # Funciones helper
│   │   └── storage.js        # Manejo de localStorage/sessionStorage
│   ├── hooks/                # Custom hooks de React
│   │   ├── useAuth.js        # Hook de autenticación
│   │   ├── useAlerts.js      # Hook de alertas
│   │   ├── useStudents.js    # Hook de estudiantes
│   │   └── useAPI.js         # Hook genérico de API
│   ├── context/              # Context providers
│   │   ├── AuthContext.jsx   # Contexto de autenticación
│   │   ├── AlertContext.jsx  # Contexto de alertas
│   │   └── ThemeContext.jsx  # Contexto de tema
│   ├── styles/               # Estilos globales
│   │   ├── global.css        # Estilos globales
│   │   ├── variables.css     # Variables CSS
│   │   └── reset.css         # Reset CSS
│   ├── config/               # Configuración
│   │   ├── apiConfig.js      # Configuración de API
│   │   └── appConfig.js      # Configuración de aplicación
│   ├── App.jsx               # Componente principal
│   ├── index.js              # Punto de entrada
│   └── routes.js             # Configuración de rutas
├── package.json              # Dependencias de frontend
├── .env                      # Variables de entorno
└── README.md                 # Documentación de frontend
```

## Backend

```
backend/
├── src/
│   ├── controllers/          # Controladores (lógica de negocio)
│   │   ├── authController.js      # Controlador de autenticación
│   │   ├── studentController.js   # Controlador de estudiantes
│   │   ├── communicationController.js # Controlador de comunicaciones
│   │   ├── appointmentController.js # Controlador de citas
│   │   ├── documentController.js  # Controlador de documentos
│   │   ├── alertController.js     # Controlador de alertas
│   │   ├── reportController.js    # Controlador de reportes
│   │   ├── userController.js      # Controlador de usuarios
│   │   └── adminController.js     # Controlador de administración
│   ├── models/               # Modelos de base de datos
│   │   ├── User.js
│   │   ├── Student.js
│   │   ├── Communication.js
│   │   ├── Appointment.js
│   │   ├── Document.js
│   │   ├── Career.js
│   │   ├── Alert.js
│   │   └── AuditLog.js
│   ├── routes/               # Rutas de la API
│   │   ├── index.js         # Rutas principales
│   │   ├── authRoutes.js    # Rutas de autenticación
│   │   ├── studentRoutes.js # Rutas de estudiantes
│   │   ├── communicationRoutes.js # Rutas de comunicaciones
│   │   ├── appointmentRoutes.js # Rutas de citas
│   │   ├── documentRoutes.js # Rutas de documentos
│   │   ├── alertRoutes.js   # Rutas de alertas
│   │   ├── reportRoutes.js  # Rutas de reportes
│   │   ├── userRoutes.js    # Rutas de usuarios
│   │   └── adminRoutes.js   # Rutas de administración
│   ├── middleware/           # Middleware de Express
│   │   ├── authMiddleware.js       # Middleware de autenticación
│   │   ├── roleMiddleware.js       # Middleware de roles
│   │   ├── validationMiddleware.js # Middleware de validación
│   │   ├── errorMiddleware.js      # Middleware de errores
│   │   ├── rateLimitMiddleware.js  # Middleware de rate limiting
│   │   └── loggerMiddleware.js     # Middleware de logging
│   ├── config/               # Configuración
│   │   ├── database.js      # Configuración de base de datos
│   │   ├── redis.js         # Configuración de Redis (opcional)
│   │   ├── twilio.js        # Configuración de Twilio
│   │   ├── whatsapp.js      # Configuración de WhatsApp
│   │   └── app.js           # Configuración de aplicación
│   ├── utils/               # Utilidades
│   │   ├── logger.js        # Logger
│   │   ├── email.js         # Utilidades de email
│   │   ├── sms.js           # Utilidades de SMS
│   │   ├── encryption.js    # Utilidades de encriptación
│   │   ├── validators.js    # Validadores
│   │   └── helpers.js       # Funciones helper
│   ├── services/             # Servicios externos
│   │   ├── dniService.js    # Servicio de consulta DNI
│   │   ├── twilioService.js # Servicio de Twilio
│   │   ├── whatsappService.js # Servicio de WhatsApp
│   │   ├── emailService.js  # Servicio de email
│   │   └── aiService.js     # Servicio de IA (opcional)
│   ├── seeds/                # Datos iniciales
│   │   ├── seedUsers.js
│   │   ├── seedCareers.js
│   │   ├── seedLocations.js
│   │   └── seedSchedules.js
│   ├── tests/                # Tests
│   │   ├── unit/            # Tests unitarios
│   │   ├── integration/     # Tests de integración
│   │   └── e2e/             # Tests end-to-end
│   ├── app.js                # Aplicación Express
│   └── server.js             # Servidor
├── uploads/                  # Archivos subidos (documentos, etc.)
├── logs/                     # Logs de la aplicación
├── package.json              # Dependencias de backend
├── .env                      # Variables de entorno
└── README.md                 # Documentación de backend
```

## Database

```
database/
├── schema/                   # Esquemas de base de datos
│   ├── create_tables.sql     # Script de creación de tablas
│   ├── create_indexes.sql    # Script de creación de índices
│   ├── create_views.sql      # Script de creación de vistas
│   └── create_functions.sql  # Script de funciones/trigger
├── migrations/               # Migraciones de base de datos
│   ├── 001_initial_schema.sql
│   ├── 002_add_user_alerts.sql
│   ├── 003_add_documents.sql
│   └── ...
├── seeds/                    # Datos iniciales
│   ├── seed_careers.sql
│   ├── seed_locations.sql
│   ├── seed_schedules.sql
│   ├── seed_users.sql
│   └── seed_config.sql
├── backups/                  # Backups de base de datos
│   ├── manual/               # Backups manuales
│   └── automatic/            # Backups automáticos
└── README.md                 # Documentación de base de datos
```

## Docs

```
docs/
├── database-schema.md        # Esquema de base de datos
├── project-structure.md      # Estructura del proyecto
├── api-documentation.md      # Documentación de API
├── deployment-guide.md       # Guía de despliegue
├── installation-guide.md     # Guía de instalación
├── user-guide.md             # Guía de usuario
├── development-guide.md      # Guía de desarrollo
└── architecture.md          # Documentación de arquitectura
```

## Assets

```
assets/
├── images/                   # Imágenes
│   ├── logo.png
│   ├── favicon.ico
│   ├── background.jpg
│   └── icons/
├── fonts/                    # Fuentes personalizadas
│   └── custom-font.ttf
└── documents/                # Documentos de referencia
    └── manual.pdf
```

## Archivos de Configuración

### .env.example
```env
# Frontend
REACT_APP_API_URL=http://localhost:3001/api
REACT_APP_APP_NAME=SENATI Digital
REACT_APP_VERSION=1.0.0

# Backend
PORT=3001
NODE_ENV=development
DATABASE_URL=postgresql://user:password@localhost:5432/senati_db
JWT_SECRET=your-secret-key
JWT_EXPIRES_IN=24h

# Twilio
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_PHONE_NUMBER=your_phone_number

# WhatsApp
WHATSAPP_API_KEY=your_whatsapp_api_key
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id

# Email
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your_email@gmail.com
SMTP_PASSWORD=your_password

# Redis (opcional)
REDIS_URL=redis://localhost:6379

# DNI API
DNI_API_URL=https://api.peru.com
DNI_API_KEY=your_dni_api_key
```

### .gitignore
```
# Dependencies
node_modules/
package-lock.json
yarn.lock

# Environment variables
.env
.env.local
.env.development.local
.env.test.local
.env.production.local

# Logs
logs/
*.log
npm-debug.log*
yarn-debug.log*
yarn-error.log*

# Database
database/backups/
*.sql

# Uploads
backend/uploads/

# IDE
.vscode/
.idea/
*.swp
*.swo
*~

# OS
.DS_Store
Thumbs.db

# Build
frontend/build/
frontend/dist/

# Testing
coverage/
.nyc_output/

# Misc
*.tmp
*.temp
```

## Tecnologías Sugeridas

### Frontend
- **Framework**: React.js o Next.js
- **Estado**: Redux Toolkit o Context API
- **Rutas**: React Router
- **UI**: Material-UI, Ant Design o Tailwind CSS
- **Formularios**: React Hook Form
- **Validación**: Yup o Zod
- **Gráficos**: Chart.js o Recharts
- **HTTP**: Axios

### Backend
- **Runtime**: Node.js
- **Framework**: Express.js
- **Base de datos**: PostgreSQL con Sequelize o Prisma ORM
- **Autenticación**: JWT
- **Validación**: Joi o express-validator
- **Documentación**: Swagger/OpenAPI
- **Logging**: Winston o Morgan
- **Testing**: Jest y Supertest

### DevOps
- **Contenedores**: Docker y Docker Compose
- **CI/CD**: GitHub Actions o GitLab CI
- **Hosting**: AWS, Azure o Google Cloud
- **CDN**: Cloudflare
- **Monitorización**: New Relic o Datadog

## Flujo de Desarrollo Sugerido

1. **Configurar entorno de desarrollo**
   - Clonar repositorio
   - Instalar dependencias (frontend y backend)
   - Configurar variables de entorno
   - Configurar base de datos

2. **Implementar backend**
   - Configurar servidor Express
   - Crear modelos de base de datos
   - Implementar rutas y controladores
   - Configurar middleware
   - Implementar autenticación

3. **Implementar frontend**
   - Configurar aplicación React
   - Crear componentes base
   - Implementar páginas principales
   - Conectar con API
   - Implementar rutas

4. **Integración**
   - Conectar frontend con backend
   - Implementar autenticación
   - Probar flujos principales
   - Implementar alertas

5. **Testing**
   - Escribir tests unitarios
   - Escribir tests de integración
   - Probar manualmente
   - Corregir bugs

6. **Despliegue**
   - Configurar servidor de producción
   - Configurar base de datos de producción
   - Desplegar backend
   - Desplegar frontend
   - Configurar dominio y SSL
