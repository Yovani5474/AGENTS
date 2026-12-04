# Panel de Administración - wb-admin

## Descripción
Panel de administración para gestionar el sistema completo de digitalización de fichas de datos SENATI. Este módulo permite el control total del sistema, gestión de usuarios, configuración y monitoreo.

## Sistema de Autenticación y Control de Acceso

### 🔐 Sistema de Login
- **Autenticación segura**: Usuario y contraseña encriptados
- **Autenticación 2FA (Opcional)**: Doble factor de autenticación para mayor seguridad
- **Recuperación de contraseña**: Sistema de recuperación seguro por email
- **Sesiones con timeout**: Cierre automático después de inactividad
- **Intentos limitados**: Bloqueo temporal después de múltiples intentos fallidos

### 👥 Roles y Permisos de Usuario

**Rol: Super Administrador**
- Acceso total a todas las funcionalidades
- Gestión de usuarios y permisos
- Configuración del sistema
- Ver todos los datos y reportes
- Eliminar registros críticos

**Rol: Administrador**
- Gestión de solicitudes
- Ver y editar datos de estudiantes
- Generar reportes
- Configuración básica del sistema
- No puede gestionar usuarios

**Rol: Asesor/Operador**
- Ver y editar solicitudes asignadas
- Realizar llamadas y comunicaciones
- Cambiar estados de solicitudes
- Ver reportes básicos
- Acceso limitado a configuración

**Rol: Auditor (Solo lectura)**
- Ver todos los datos sin editar
- Acceso a reportes y métricas
- Auditoría de cambios
- Sin permisos de modificación

## Funcionalidades del Panel de Administración

### 📊 Dashboard Principal
- **KPIs en tiempo real**:
  - Total de solicitudes registradas
  - Solicitudes por estado (Pendiente, Recibido, En Revisión, etc.)
  - Tasa de conversión (Solicitudes → Matriculados)
  - Llamadas realizadas hoy
  - Estudiantes contactados esta semana
- **Gráficos visuales**:
  - Solicitudes por carrera
  - Distribución geográfica
  - Tendencia de solicitudes (últimos 30 días)
  - Horarios preferidos de contacto
- **Alertas y notificaciones**:
  - Solicitudes pendientes de atención
  - Citas agendadas para hoy
  - Recordatorios de seguimiento
  - Alertas del sistema
  - Solicitudes sin calificación de interés completada
  - KPIs bajo el objetivo
  - Errores de integración (API DNI, telefonía, etc.)

### 🚨 Sistema de Alertas Avanzado
- **🔴 Alertas Críticas (No ignorables)**:
  - Solicitudes pendientes por más de 48 horas
  - Citas agendadas para hoy sin atender
  - Errores críticos del sistema
  - Intentos fallidos de login (posible intrusión)
  - Sin botón "X" para cerrar - solo desaparecen al resolver
- **🟡 Alertas Importantes (Cierre temporal)**:
  - Solicitudes pendientes por más de 24 horas
  - Citas agendadas para mañana
  - Estudiantes sin calificación de interés
  - KPIs bajo el objetivo semanal
  - Tienen botón "X" pero reaparecen después de 1 hora
- **🟢 Alertas Informativas (Descartables)**:
  - Nuevos usuarios registrados
  - Reportes generados
  - Actualizaciones del sistema
  - Se pueden cerrar permanentemente
- **Mecanismos de persistencia**:
  - Alertas importantes reaparecen periódicamente
  - Persistencia entre sesiones
  - Indicador de urgencia por tiempo pendiente
  - Sonido de notificación al reaparecer

### 👤 Gestión de Usuarios
- **Crear usuarios**: Registrar nuevos administradores, asesores, operadores
- **Editar usuarios**: Modificar información, roles, permisos
- **Eliminar usuarios**: Desactivar cuentas (no borra datos, solo acceso)
- **Asignar roles**: Configurar permisos granulares
- **Historial de actividad**: Ver qué hace cada usuario
- **Estado de cuenta**: Activo/Inactivo/Suspendido
- **Último acceso**: Fecha y hora del último login

### 📋 Gestión de Solicitudes
- **Vista lista**: Tabla con todas las solicitudes
- **Filtros avanzados**:
  - Por estado
  - Por carrera
  - Por fecha de registro
  - Por asignado a
  - Por departamento/provincia/distrito
  - Por nivel de interés (escala 1-5)
  - Por calificación completada/no completada
- **Búsqueda**: Por nombre, DNI, celular, email
- **Asignación de solicitudes**: Asignar a asesores específicos
- **Acciones masivas**:
  - Cambiar estado en lote
  - Asignar a usuario en lote
  - Exportar selección
  - Eliminar en lote (con confirmación)
- **Vista Kanban**: Arrastrar y soltar solicitudes entre estados
- **Validación de campos obligatorios**:
  - Verificar que la calificación de interés esté completada
  - Alertar si faltan campos requeridos
  - Bloquear acciones si la solicitud está incompleta

### 📞 Gestión de Comunicaciones
- **Historial de llamadas**: Registro completo de todas las llamadas
- **Historial de WhatsApp**: Mensajes enviados y recibidos
- **Historial de emails**: Correos de seguimiento
- **Grabaciones de llamadas**: Reproducir audios (si está habilitado)
- **Notas de contacto**: Ver observaciones de cada comunicación
- **Métricas de contacto**:
  - Llamadas exitosas vs no contestadas
  - Tiempo promedio de llamada
  - Tasas de respuesta por canal
  - Mejores horarios para contactar

### 🎓 Gestión de Carreras
- **Catálogo de carreras**: Lista de todas las carreras disponibles
- **Agregar/Editar carreras**: Crear nuevas carreras o modificar existentes
- **Categorías**: Agrupar carreras por área (Mecánica, Electricidad, Informática, etc.)
- **Estado**: Activa/Inactiva
- **Información adicional**: Descripción, requisitos, duración
- **Métricas por carrera**: Cuántos estudiantes interesados, cuántos matriculados

### 📍 Gestión de Ubicaciones
- **Departamentos**: Lista de departamentos de Perú
- **Provincias**: Provincias por departamento
- **Distritos**: Distritos por provincia
- **Autocompletado jerárquico**: Selección en cascada
- **Estadísticas geográficas**: De dónde provienen los estudiantes

### ⏰ Gestión de Horarios de Contacto
- **Configuración de horarios**: Definir los horarios disponibles para contacto
  - La V de 08:00 a.m. a 2:00 p.m.
  - La V de 01:00 p.m. a 6:00 p.m.
  - La V de 06:00 p.m. a 8:00 p.m.
- **Horarios personalizados**: Crear horarios adicionales según necesidad
- **Bloqueo de horarios**: Definir horarios no disponibles (feriados, mantenimiento)
- **Análisis de horarios preferidos**: Ver qué horarios son más efectivos
- **Asignación automática**: Sugerir mejor horario según disponibilidad del asesor

### 📄 Gestión de Documentos Adjuntos
- **Subida de documentos**: Permitir adjuntar documentos a solicitudes
  - DNI escaneado
  - Certificados de estudios
  - Fotos
  - Otros documentos
- **Validación de documentos**: Verificar formato y tamaño
- **Almacenamiento seguro**: Encriptación y control de acceso
- **Historial de documentos**: Versiones y cambios
- **Descarga masiva**: Exportar documentos de múltiples solicitudes
- **OCR opcional**: Extraer texto de documentos escaneados

### 🎯 Sistema de Priorización de Solicitudes
- **Prioridad automática**: Asignar prioridad según:
  - Nivel de interés (1-5)
  - Tiempo desde registro
  - Carrera con alta demanda
  - Ubicación estratégica
- **Etiquetas de prioridad**: Alta, Media, Baja
- **Ordenamiento automático**: Lista ordenada por prioridad
- **Reglas personalizables**: Configurar criterios de priorización
- **Alertas de prioridad alta**: Notificar cuando hay solicitudes de alta prioridad

### ⚙️ Configuración del Sistema

**Configuración General**
- **Nombre del sistema**: Título personalizado
- **Logo**: Subir logo de SENATI
- **Colores del tema**: Personalizar colores de la interfaz
- **Idioma predeterminado**: Español, inglés, etc.
- **Zona horaria**: Configurar horario local

**Configuración de Solicitudes**
- **Campos obligatorios**: Definir qué campos son requeridos
- **Validaciones personalizadas**: Reglas de validación adicionales
- **Estados personalizados**: Crear o modificar estados del workflow
- **Etiquetas/Categorías**: Crear etiquetas para clasificar solicitudes

**Configuración de Comunicaciones**
- **Integración Twilio**: Configurar API key, SID, números telefónicos
- **Integración WhatsApp**: Configurar Business API
- **Plantillas de mensajes**: Crear templates para WhatsApp y SMS
- **Plantillas de email**: Crear templates de correo
- **Horarios de llamadas**: Definir horarios permitidos para llamadas automáticas

**Configuración de Autocompletado DNI**
- **API de consulta**: Seleccionar proveedor (RENIEC, API Perú, etc.)
- **Credenciales API**: Configurar keys y tokens
- **Límites de consulta**: Configurar límites diarios/mensuales
- **Caché**: Configurar tiempo de caché para consultas

**Configuración de Seguridad**
- **Política de contraseñas**: Longitud mínima, caracteres especiales
- **Expiración de sesiones**: Tiempo de inactividad antes de logout
- **Intentos de login**: Número máximo de intentos antes de bloqueo
- **2FA obligatorio**: Requerir doble factor para ciertos roles
- **IP permitidas**: Restringir acceso por dirección IP (opcional)

### 🌐 Portal Público para Estudiantes

**Formulario Público de Registro**
- **URL accesible**: Formulario disponible para estudiantes en web pública
- **Diseño responsive**: Funciona en móvil, tablet y escritorio
- **Validación en tiempo real**: Feedback inmediato al completar campos
- **Autocompletado DNI**: Mismo sistema que el panel admin
- **Carga de documentos**: Estudiantes pueden subir DNI, certificados, fotos
- **Previsualización**: Ver datos antes de enviar
- **Confirmación por email**: Recibir notificación al completar registro
- **Código de seguimiento**: Generar código único para rastrear solicitud

**Seguimiento de Estado del Estudiante**
- **Consulta por DNI**: Ingresar DNI para ver estado de solicitud
- **Consulta por código**: Usar código de seguimiento
- **Historial de estados**: Ver todos los cambios de estado
- **Próximos pasos**: Indicar qué debe hacer el estudiante
- **Documentos pendientes**: Mostrar qué documentos faltan
- **Citas agendadas**: Ver fecha y hora de entrevista
- **Calendario interactivo**: Visualizar fechas importantes

**Área Personal del Estudiante**
- **Perfil**: Ver y editar información personal
- **Documentos**: Subir, ver y descargar documentos
- **Historial de comunicaciones**: Ver llamadas, mensajes, emails recibidos
- **Notificaciones**: Recibir alertas de cambios en su solicitud
- **Calendario**: Ver fechas importantes (citas, plazos)
- **Mensajes**: Comunicación directa con asesores (chat interno)
- **Firma digital**: Firmar documentos digitalmente
- **Encuestas**: Completar encuestas de satisfacción
- **Preferencias**: Configurar cómo desea ser contactado

**Auto-servicio para Estudiantes**
- **Agendar cita**: Programar su propia entrevista en horarios disponibles
- **Reprogramar cita**: Cambiar fecha/hora si hay disponibilidad
- **Cancelar cita**: Cancelar con anticipación
- **Actualizar datos**: Modificar información personal si hay cambios
- **Subir documentos adicionales**: Agregar documentos faltantes
- **Ver requisitos**: Lista de requisitos para matriculación
- **Ver carreras**: Información detallada de carreras disponibles
- **Preguntas frecuentes**: FAQ con respuestas comunes
- **Chatbot de ayuda**: Asistente virtual 24/7

**Seguridad del Portal Público**
- **CAPTCHA**: Protección contra bots y spam
- **Validación de email**: Confirmación de correo electrónico
- **Límite de intentos**: Evitar múltiples registros del mismo usuario
- **Encriptación HTTPS**: Todas las comunicaciones seguras
- **Protección de datos**: Cumplimiento con GDPR y leyes locales
- **Acceso limitado**: Solo a información propia del estudiante
- **Log de accesos**: Registro de intentos de acceso

**Configuración del Portal Público**
- **Personalización de branding**: Logo, colores, nombre
- **Texto personalizable**: Mensajes de bienvenida, instrucciones
- **Horarios disponibles**: Configurar horarios para agendar citas
- **Documentos requeridos**: Definir qué documentos son obligatorios
- **Estado del portal**: Activar/desactivar temporalmente
- **Mantenimiento programado**: Configurar horas de mantenimiento
- **Multiidioma**: Español, inglés, quechua, etc.

### 🤖 Funcionalidades Avanzadas de Inteligencia Artificial

**Sistema de Recomendación de Carreras**
- **Análisis de perfil**: Evaluar intereses, habilidades, ubicación
- **Recomendación personalizada**: Sugerir carreras según perfil
- **Explicación de recomendación**: Por qué se recomienda cada carrera
- **Comparación de carreras**: Tabla comparativa entre opciones
- **Tasa de éxito**: Mostrar porcentaje de éxito en cada carrera
- **Salida laboral**: Información sobre oportunidades de trabajo
- **Videos informativos**: Enlaces a videos sobre cada carrera
- **Test vocacional**: Test interactivo para ayudar a decidir

**Análisis Predictivo de Admisiones**
- **Predicción de matriculación**: Probabilidad de que un estudiante se matricule
- **Puntuación de lead**: Asignar puntaje a cada solicitud
- **Segmentación automática**: Clasificar en grupos (alto, medio, bajo potencial)
- **Factores de influencia**: Identificar qué factores más influyen
- **Alertas de abandono**: Predecir qué estudiantes podrían abandonar
- **Modelos entrenables**: Mejorar predicciones con más datos
- **Dashboard de predicciones**: Visualizar predicciones y accuracy

**Chatbot Inteligente 24/7**
- **Preguntas frecuentes**: Responder preguntas comunes automáticamente
- **NLP**: Procesamiento de lenguaje natural para entender preguntas
- **Contexto conversacional**: Recordar contexto de la conversación
- **Multicanal**: Web, WhatsApp, Facebook Messenger
- **Transferencia a humano**: Escalar a asesor cuando sea necesario
- **Aprendizaje continuo**: Mejorar respuestas con el tiempo
- **Personalización**: Adaptar respuestas según perfil del estudiante
- **Análisis de sentimiento**: Detectar frustración o satisfacción

**Clasificación Automática de Leads**
- **Priorización automática**: Asignar prioridad según IA
- **Rutas de comunicación**: Sugerir mejor canal (llamada, WhatsApp, email)
- **Mejor momento para contactar**: Sugerir horario óptimo
- **Script personalizado**: Generar script de llamada adaptado al perfil
- **Segmentación por comportamiento**: Agrupar por patrones similares
- **Detección de duplicados**: Identificar estudiantes duplicados automáticamente
- **Enriquecimiento de datos**: Completar información faltante con fuentes externas

**Asistente de Llamadas Inteligente**
- **Script dinámico**: Guía de llamada que se adapta en tiempo real
- **Transcripción en tiempo real**: Convertir voz a texto durante llamada
- **Análisis de sentimiento**: Detectar tono y emoción del estudiante
- **Palabras clave**: Destacar información importante mencionada
- **Sugerencias de respuestas**: Proponer respuestas durante la llamada
- **Resumen automático**: Generar resumen al finalizar la llamada
- **Evaluación de calidad**: Calificar la llamada automáticamente
- **Coaching**: Sugerir mejoras para el asesor

**Generación de Contenido Automático**
- **Plantillas de email**: Generar emails personalizados automáticamente
- **Plantillas de WhatsApp**: Crear mensajes personalizados
- **Reportes automáticos**: Generar reportes con insights de IA
- **Resúmenes ejecutivos**: Crear resúmenes de datos complejos
- **Traducción automática**: Traducir contenido a múltiples idiomas
- **Personalización de nombres**: Usar nombre del estudiante en comunicaciones

**Análisis de Datos Avanzado**
- **Detección de anomalías**: Identificar patrones inusuales
- **Clustering**: Agrupar estudiantes por similitudes
- **Correlaciones**: Encontrar relaciones entre variables
- **Tendencias temporales**: Detectar tendencias y estacionalidad
- **Comparativas benchmark**: Comparar con períodos anteriores
- **Recomendaciones de acción**: Sugerir acciones basadas en datos
- **Forecasts**: Proyectar futuros resultados

**Configuración de IA**
- **Modelos configurables**: Elegir entre diferentes modelos de IA
- **Umbrales personalizables**: Ajustar sensibilidad de predicciones
- **Reglas de negocio**: Definir reglas que la IA debe respetar
- **Aprendizaje activo**: Permitir feedback humano para mejorar modelos
- **Versionado de modelos**: Mantener versiones anteriores
- **A/B testing**: Probar diferentes configuraciones
- **Monitoreo de rendimiento**: Ver accuracy y métricas de IA
- **Explainability**: Explicar por qué la IA toma decisiones

### 🔐 Opciones de Seguridad Avanzadas

**Autenticación Multifactor Avanzada**
- **2FA con SMS**: Código por mensaje de texto
- **2FA con App**: Google Authenticator, Authy, Microsoft Authenticator
- **2FA con Email**: Código al correo electrónico
- **2FA con Hardware**: YubiKey, tokens físicos
- **Biometría**: Huella digital, reconocimiento facial (si dispositivo lo permite)
- **2FA condicional**: Requerir 2FA solo en situaciones de riesgo
- **Recuperación segura**: Múltiples métodos de recuperación de cuenta

**Control de Acceso Granular**
- **Permisos por módulo**: Controlar acceso a cada sección
- **Permisos por acción**: Ver, crear, editar, eliminar individualmente
- **Permisos por dato**: Restringir acceso a campos específicos
- **Permisos temporales**: Acceso por tiempo limitado
- **Delegación temporal**: Permitir delegar permisos temporalmente
- **Jerarquía de aprobación**: Requerir aprobación para acciones críticas
- **Segregación de duties**: Separar responsabilidades críticas

**Seguridad de Red y Acceso**
- **Whitelist de IPs**: Solo permitir acceso desde IPs específicas
- **Blacklist de IPs**: Bloquear IPs sospechosas
- **Geo-fencing**: Restringir acceso por ubicación geográfica
- **VPN obligatoria**: Requerir conexión VPN para acceso externo
- **Rate limiting**: Limitar número de peticiones por IP
- **DDoS protection**: Protección contra ataques DDoS
- **Firewall WAF**: Web Application Firewall

**Protección contra Ataques**
- **CSRF protection**: Tokens para prevenir ataques CSRF
- **XSS protection**: Sanitización de entradas de usuario
- **SQL Injection protection**: Prepared statements y validación
- **File upload protection**: Validación de archivos subidos
- **Clickjacking protection**: Headers de seguridad
- **Session hijacking protection**: Manejo seguro de sesiones
- **Brute force protection**: Bloqueo automático de intentos fallidos

**Encriptación Avanzada**
- **Encriptación en tránsito**: TLS 1.3 con certificados válidos
- **Encriptación en reposo**: AES-256 para base de datos
- **Encriptación de campos sensibles**: Campos específicos encriptados
- **Key management**: Gestión segura de llaves de encriptación
- **Rotation de llaves**: Rotación periódica de llaves
- **HSM**: Hardware Security Module para llaves críticas
- **Zero-knowledge proof**: Proveer sin revelar datos

**Auditoría y Monitoreo de Seguridad**
- **Logs detallados**: Registro de todas las acciones de seguridad
- **SIEM integration**: Integración con sistemas SIEM
- **Alertas de seguridad**: Notificar eventos sospechosos
- **Análisis de comportamiento**: Detectar comportamientos anómalos
- **Penetration testing**: Pruebas de penetración periódicas
- **Vulnerability scanning**: Escaneo de vulnerabilidades
- **Compliance checks**: Verificar cumplimiento de normas
- **Incident response plan**: Plan de respuesta a incidentes

**Gestión de Identidad y Acceso (IAM)**
- **Single Sign-On (SSO)**: Integración con SSO corporativo
- **LDAP/Active Directory**: Integración con directorios corporativos
- **OAuth 2.0 / OpenID Connect**: Autenticación estándar
- **SAML**: Integración con proveedores de identidad
- **Social login**: Login con Google, Microsoft, etc.
- **Provisioning automatizado**: Crear usuarios automáticamente
- **Deprovisioning**: Desactivar usuarios automáticamente al salir

**Protección de Datos y Privacidad**
- **Data masking**: Enmascarar datos sensibles en logs
- **Data retention policy**: Política de retención de datos
- **Right to be forgotten**: Eliminar datos bajo solicitud
- **Consent management**: Gestión de consentimientos
- **Privacy by design**: Privacidad desde el diseño
- **GDPR compliance**: Cumplimiento con GDPR
- **Local compliance**: Cumplimiento con leyes locales
- **Data classification**: Clasificación de datos por sensibilidad

**Copia de Seguridad y Recuperación**
- **Backups automáticos**: Copias diarias, semanales, mensuales
- **Backups incrementales**: Solo cambios desde último backup
- **Backups geográficos**: Copias en múltiples ubicaciones
- **Encriptación de backups**: Backups encriptados
- **Testing de backups**: Verificar integridad periódicamente
- **Disaster recovery plan**: Plan de recuperación de desastres
- **RTO/RPO**: Definir tiempos de recuperación
- **Failover automático**: Cambio automático a backup

### 📈 Reportes y Analytics

**Reportes Disponibles**
- **Reporte de solicitudes**: Total, por estado, por carrera, por fecha
- **Reporte de conversiones**: Embudo de conversión (Pendiente → Matriculado)
- **Reporte de comunicaciones**: Llamadas, WhatsApp, emails
- **Reporte de asesores**: Rendimiento por asesor
- **Reporte geográfico**: Distribución por ubicación
- **Reporte temporal**: Comparativa por mes/año

**Exportación de Datos**
- **Exportar a Excel**: Formato .xlsx con múltiples hojas
- **Exportar a CSV**: Para análisis en otras herramientas
- **Exportar a PDF**: Reportes formateados para presentación
- **Filtros personalizados**: Exportar solo lo necesario
- **Programación de exportaciones**: Exportaciones automáticas programadas

**Dashboard Avanzado**
- **KPIs personalizados**: Crear métricas a medida
- **Gráficos interactivos**: Filtrar por período, carrera, ubicación
- **Comparativas**: Comparar períodos, regiones, asesores
- **Tendencias**: Análisis de tendencias y proyecciones
- **Alertas automáticas**: Notificar cuando se cumplan ciertas condiciones

### 🔔 Sistema de Notificaciones

**Notificaciones Internas**
- **En el panel**: Notificaciones en tiempo real dentro del sistema
- **Por email**: Enviar alertas al correo del usuario
- **Por SMS**: Alertas críticas por mensaje de texto
- **Push**: Notificaciones push en navegador (si está habilitado)

**Tipos de Notificaciones**
- Nueva solicitud registrada
- Cambio de estado importante
- Cita agendada para hoy
- Recordatorio de seguimiento
- Alerta de sistema (errores, problemas)
- Reporte generado
- Solicitudes sin calificación de interés
- Solicitud asignada a asesor

**Configuración de Notificaciones**
- Preferencias por usuario: Cada usuario configura qué notificaciones recibir
- Canales: Elegir entre email, SMS, push, etc.
- Frecuencia: Inmediato, resumen diario, resumen semanal

### 📝 Auditoría y Logs

**Registro de Actividades**
- **Todas las acciones**: Registro completo de cada acción en el sistema
- **Usuario responsable**: Quién realizó cada acción
- **Fecha y hora**: Timestamp preciso de cada evento
- **IP de origen**: Desde dónde se realizó la acción
- **Tipo de acción**: Crear, editar, eliminar, ver, exportar, etc.

**Tipos de Eventos Registrados**
- Login y logout
- Crear/editar/eliminar solicitudes
- Cambiar estados
- Realizar llamadas
- Enviar mensajes
- Modificar configuración
- Crear/editar/eliminar usuarios
- Exportar datos
- Cambios en permisos

**Filtros de Auditoría**
- Por usuario
- Por tipo de acción
- Por fecha
- Por módulo (solicitudes, usuarios, configuración, etc.)
- Exportar logs a CSV/Excel

### 🔒 Seguridad del Panel

**Medidas de Seguridad**
- **Encriptación SSL/TLS**: Todas las comunicaciones encriptadas
- **Encriptación de base de datos**: Datos sensibles encriptados en reposo
- **Autenticación robusta**: Contraseñas seguras, 2FA opcional
- **Control de acceso**: Roles y permisos granulares
- **Logs de auditoría**: Registro completo de actividades
- **Backups automáticos**: Copias de seguridad diarias
- **Protección contra ataques**: CSRF, XSS, SQL Injection

**Políticas de Seguridad**
- **Contraseñas**: Mínimo 8 caracteres, mayúsculas, minúsculas, números, símbolos
- **Sesiones**: Timeout de 30 minutos de inactividad
- **Intentos**: Bloqueo después de 5 intentos fallidos (15 minutos)
- **Cambios de contraseña**: Obligatorio cada 90 días (configurable)
- **Historial de contraseñas**: No repetir las últimas 5 contraseñas

## Prototipo de Interfaz del Panel Admin

### Pantalla de Login
```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                    [LOGO SENATI]                            │
│                                                             │
│                  PANEL DE ADMINISTRACIÓN                     │
│                                                             │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Usuario: [_____________________________]                  │
│                                                             │
│  Contraseña: [_____________________________]                │
│                                                             │
│  [☑] Recordarme                                             │
│                                                             │
│            [INICIAR SESIÓN]                                 │
│                                                             │
│          ¿Olvidaste tu contraseña?                          │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Dashboard Principal
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 🔔 [3]  👤 Admin  [Configuración ▼]  [Cerrar Sesión]                   │
├─────────────────────────────────────────────────────────────────────────┤
│ 📊 DASHBOARD PRINCIPAL                                                  │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ ┌───────────────┐ ┌───────────────┐ ┌───────────────┐ ┌───────────────┐ │
│ │ 1,234         │ │   456         │ │    89%        │ │   234         │ │
│ │ Solicitudes   │ │   Matriculados│ │ Conversión    │ │  Llamadas Hoy │ │
│ └───────────────┘ └───────────────┘ └───────────────┘ └───────────────┘ │
│                                                                         │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Solicitudes por Estado                                                │ │
│ │ 📊 [Gráfico de barras]                                                │ │
│ │ Pendiente: 500 | Recibido: 300 | En Revisión: 200 | ...              │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ┌───────────────────────────────┐ ┌───────────────────────────────────┐ │
│ │ Solicitudes por Carrera       │ │ Tendencia (Últimos 30 días)       │ │
│ │ 📊 [Gráfico circular]         │ │ 📈 [Gráfico de línea]             │ │
│ │ Mecánica: 30%                 │ │                                   │ │
│ │ Electricidad: 25%             │ │                                   │ │
│ │ Informática: 20%              │ │                                   │ │
│ └───────────────────────────────┘ └───────────────────────────────────┘ │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│ � ALERTAS CRÍTICAS (No ignorables)                                     │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ ⚠️ 5 solicitudes pendientes por más de 48 horas [Ver →]              │ │
│ │    (No se puede cerrar - Debe atenderse para desaparecer)            │ │
│ │ 📅 3 citas agendadas para hoy sin atender [Ver →]                     │ │
│ │    (No se puede cerrar - Debe atenderse para desaparecer)            │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🟡 ALERTAS IMPORTANTES (Reaparecen en 1 hora)                           │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ ⭐ 12 solicitudes sin calificación de interés [Ver →]          [X]   │ │
│ │    (Reaparecerá en 1 hora si no se resuelve)                         │ │
│ │ 📊 Tasa de conversión esta semana: 75% (objetivo: 80%) [Ver →] [X]  │ │
│ │    (Reaparecerá en 1 hora si no se resuelve)                         │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🟢 INFORMACIÓN (1)                                                       │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Nuevo usuario registrado: María Gómez (Asesor) [Ver →]          [X]   │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────┘
```

### Vista de Gestión de Usuarios
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 👤 GESTIÓN DE USUARIOS                                                  │
├─────────────────────────────────────────────────────────────────────────┤
│ [Buscar usuario...]  [Filtro por Rol: ▼]  [+ Nuevo Usuario]  [Exportar]│
├─────────────────────────────────────────────────────────────────────────┤
│ Nombre          | Email              | Rol           | Estado | Acciones│
├─────────────────────────────────────────────────────────────────────────┤
│ Juan Pérez      | juan@senati.edu.pe | Super Admin   | ✅ Activo|[✏️][🔒]│
│ María Gómez     | maria@senati.edu.pe| Asesor        | ✅ Activo|[✏️][🔒]│
│ Carlos López    | carlos@senati.edu.pe| Auditor       | ✅ Activo|[✏️][🔒]│
│ Ana Rodríguez   | ana@senati.edu.pe | Administrador | ⏸️ Inactivo|[✏️][🔒]│
└─────────────────────────────────────────────────────────────────────────┘
```

### Vista de Configuración
```
┌─────────────────────────────────────────────────────────────────────────┐
│ ⚙️ CONFIGURACIÓN DEL SISTEMA                                            │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ 📑 General  👥 Usuarios  📋 Solicitudes  📞 Comunicaciones              │
│ 🔍 Autocompletado DNI  🔒 Seguridad  📊 Reportes  🔔 Notificaciones     │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ ⚙️ CONFIGURACIÓN GENERAL                                                │
│                                                                         │
│ Nombre del sistema: [SENATI Digital]                                    │
│ Logo: [Subir logo...] [🖼️ Logo actual]                                  │
│ Tema de colores: [🎨 Personalizar]                                      │
│ Idioma predeterminado: [Español ▼]                                      │
│ Zona horaria: [Lima, Perú (GMT-5) ▼]                                    │
│                                                                         │
│ [💾 Guardar cambios]  [↩️ Restaurar valores por defecto]                 │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

## Flujo de Trabajo del Administrador

### Inicio de Sesión
1. Acceder a URL del panel admin (ej: admin.senati-digital.com)
2. Ingresar usuario y contraseña
3. (Opcional) Ingresar código 2FA si está habilitado
4. Sistema verifica credenciales y permisos
5. Acceso al dashboard según rol asignado

### Gestión Diaria
1. **Revisar dashboard**: Ver KPIs y alertas del día
2. **Atender solicitudes pendientes**: Priorizar según urgencia
3. **Asignar solicitudes**: Distribuir entre asesores
4. **Monitorear comunicaciones**: Ver llamadas y mensajes del día
5. **Revisar reportes**: Ver métricas y tendencias
6. **Gestionar usuarios** (si es Super Admin): Crear/editar usuarios según necesidad

### Gestión Semanal
1. **Revisar reportes semanales**: Analizar tendencias
2. **Reunión con equipo**: Presentar métricas y ajustar estrategias
3. **Optimizar procesos**: Basado en datos de la semana
4. **Capacitación**: Entrenar al equipo en nuevas funcionalidades
5. **Mantenimiento**: Revisar logs, errores, actualizaciones

## Seguridad y Buenas Prácticas

### Para los Administradores
- ✅ Usar contraseñas fuertes y únicas
- ✅ Habilitar 2FA cuando esté disponible
- ✅ No compartir credenciales con nadie
- ✅ Cerrar sesión al terminar de trabajar
- ✅ Revisar regularmente el historial de actividad
- ✅ Reportar actividades sospechosas inmediatamente
- ✅ Mantener el navegador y sistema actualizados

### Para el Sistema
- ✅ Backups automáticos diarios
- ✅ Encriptación de datos sensibles
- ✅ Monitoreo de intentos de intrusión
- ✅ Actualizaciones regulares de seguridad
- ✅ Pruebas de penetración periódicas
- ✅ Política de retención de datos
- ✅ Cumplimiento con leyes de protección de datos

## Integración con el Sistema Principal

El panel de administración (wb-admin) se integra con:

- **Formulario público**: Recibe las solicitudes creadas por estudiantes
- **Base de datos central**: Comparte la misma base de datos que el formulario
- **Sistema de telefonía**: Usa las mismas credenciales de Twilio/WhatsApp
- **API de DNI**: Usa la misma configuración de autocompletado
- **Sistema de notificaciones**: Envía alertas desde el mismo servicio

## Próximos Pasos para el Desarrollo

1. **Diseño de base de datos de usuarios**: Tabla de usuarios, roles, permisos
2. **Implementación de autenticación**: Sistema de login seguro
3. **Desarrollo del dashboard**: Interfaz principal con KPIs
4. **Módulo de gestión de usuarios**: CRUD de usuarios y roles
5. **Módulo de configuración**: Formularios de configuración del sistema
6. **Integración con sistema principal**: Conexión con formulario y base de datos
7. **Implementación de seguridad**: 2FA, encriptación, logs
8. **Pruebas de seguridad**: Validar todas las medidas de seguridad
9. **Capacitación**: Entrenar a los administradores en el uso del panel
