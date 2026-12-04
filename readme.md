# Digitalización del Formulario FICHA DE DATOS SENATI

## Propuesta para agilizar el ingreso de datos

### Descripción del Proyecto
Digitalizar el formulario físico "FICHA DE DATOS SENATI" para acelerar el proceso de recolección de información de los usuarios, reduciendo el tiempo de ingreso manual y minimizando errores.

### Campos del Formulario

#### Datos Personales
- **Tipo de documento**: DNI, CE
- **Número de documento**
- **Nombre**
- **Apellidos**
- **Número de apoderado**
- **Número de celular**
- **Correo electrónico**: gmail.com, hotmail.com, yahoo.com, outlook.com

#### Ubicación
- **Departamento**
- **Provincia**
- **Distrito**

#### Información Académica1
- **Colegio**
- **Año/grado**: 4to, 5to

#### Preferencias de Contacto
- **Medio de contacto**: Llamada, WhatsApp (puede seleccionar hasta 2 opciones)
- **Horario**:
  - La V de 08:00 a.m. a 2:00 p.m.
  - La V de 01:00 p.m. a 6:00 p.m.
  - La V de 06:00 p.m. a 8:00 p.m.

#### Interés
- **Interés en SENATI**: Escala del 1 al 5 (OBLIGATORIO - Campo requerido para guardar el formulario)
- **Carrera de interés**

### Gestión de Estados de Solicitud
Sistema de seguimiento del estado de cada solicitud mediante botones de acción:

**Estados Disponibles:**
- **📋 Pendiente**: Solicitud creada pero no procesada
- **✅ Recibido**: Documentación recibida y validada
- **🔍 En Revisión**: Solicitud siendo analizada por el equipo
- **⭐ Calificado**: Candidato calificado/preseleccionado
- **📞 Contactado**: Se ha realizado el contacto telefónico/WhatsApp
- **📅 Agendado**: Cita programada para entrevista
- **🎓 Matriculado**: Estudiante matriculado en SENATI
- **❌ Rechazado**: Solicitud rechazada (con motivo opcional)
- **⏸️ Pausado**: Solicitud temporalmente suspendida

**Funcionalidades de los Botones:**
- Cambio de estado con un clic
- Historial de cambios de estado con fecha y usuario
- Filtros por estado en la lista de solicitudes
- Colores visuales para identificar estados rápidamente
- Notificaciones automáticas al cambiar de estado
- Reportes de conversión por estado

## Soluciones Propuestas

### Opción 1: Aplicación Web (Recomendada)
**Tecnologías Sugeridas:**
- Frontend: React.js, Vue.js o Next.js
- Backend: Node.js con Express o Python con Flask/Django
- Base de datos: PostgreSQL o MongoDB
- Validación de formularios en tiempo real
- Almacenamiento en la nube (AWS, Azure, Google Cloud)
- **Integración telefónica**: Twilio, Plivo o Vonage para llamadas
- **WhatsApp API**: Para mensajería directa
- **WebRTC**: Llamadas desde el navegador

**Ventajas:**
- Accesible desde cualquier dispositivo
- Validación automática de datos
- Exportación a Excel/CSV/PDF
- Historial de registros
- Búsqueda y filtrado avanzado
- Multi-usuario
- **Interfaz con botones de estado**: Gestión visual del workflow de solicitudes
- **Panel Kanban opcional**: Vista tipo tablero para mover solicitudes entre estados

### Opción 2: Aplicación Móvil
**Tecnologías Sugeridas:**
- React Native o Flutter (multiplataforma)
- Base de datos local con sincronización en la nube
- Cámara para escanear documentos

**Ventajas:**
- Funciona sin internet (modo offline)
- Captura de datos en campo
- Sincronización automática
- Notificaciones push

### Opción 3: Aplicación de Escritorio
**Tecnologías Sugeridas:**
- Electron (JavaScript) o PyQt (Python)
- Base de datos local (SQLite)
- Exportación a múltiples formatos

**Ventajas:**
- Funciona sin internet
- Rápido para uso intensivo
- Integración con sistemas existentes

## Características Clave

### Validación de Datos
- Formato correcto de DNI/CE
- Validación de correo electrónico
- Número de celular con formato peruano
- Campos obligatorios

### Automatización
- **🔍 Autocompletado con DNI**: Consulta automática de datos personales usando el número de DNI
- Autocompletado de direcciones (Departamento/Provincia/Distrito)
- Sugerencias de carreras
- Cálculo automático de horarios disponibles

### Autocompletado Inteligente con DNI
**Funcionalidad:**
Al ingresar el número de DNI, el sistema consulta automáticamente los datos personales del ciudadano y completa los campos del formulario.

**Campos que se autocompletan:**
- ✅ Nombre completo
- ✅ Apellidos (paterno y materno)
- ✅ Fecha de nacimiento
- ✅ Departamento de nacimiento
- ✅ Ubicación actual (si está disponible)
- ✅ Dirección (según fuente de datos)

**Flujo de Trabajo:**
1. Usuario ingresa el número de DNI
2. Sistema valida formato (8 dígitos)
3. Sistema consulta API de RENIEC o servicio alternativo
4. Datos se cargan automáticamente en los campos correspondientes
5. Usuario verifica y corrige si es necesario
6. Usuario completa los campos restantes (celular, email, carrera, etc.)

**APIs y Servicios Disponibles:**

**Opción 1: RENIEC API (Oficial)**
- Fuente oficial del gobierno peruano
- Requiere autorización y credenciales
- Datos 100% verificados y actualizados
- Ventajas: Máxima precisión y legalidad

**Opción 2: Servicios de Consulta de DNI (Terceros)**
- API Perú, PeruAPI, DNI Perú
- Servicio con planes mensuales
- Consultas rápidas y confiables
- Ventajas: Fácil integración, documentación completa

**Opción 3: Base de Datos Local (Opcional)**
- Almacenar datos de estudiantes previamente registrados
- Consulta instantánea
- Se actualiza cuando se registra un nuevo estudiante
- Ventajas: Ideal para estudiantes recurrentes, muy rápido

**Ejemplo de Implementación:**
```javascript
// Al ingresar DNI
async function consultarDNI(dni) {
  if (dni.length !== 8) return;

  // Primero buscar en base de datos local
  const localData = await buscarEnBDLocal(dni);
  if (localData) {
    autocompletarCampos(localData);
    return;
  }

  // Si no está, consultar API externa
  const apiData = await consultarAPIPeru(dni);
  if (apiData) {
    autocompletarCampos(apiData);
    guardarEnBDLocal(dni, apiData); // Cachear para futuras consultas
  }
}
```

**Consideraciones Importantes:**
- 🔒 **Privacidad**: Los datos personales deben estar protegidos y cumplir con la ley de protección de datos
- ✅ **Consentimiento**: Informar al usuario que se consultarán sus datos
- 🔄 **Verificación**: Permitir que el usuario corrija los datos si hay errores
- 💾 **Caché**: Guardar consultas previas para optimizar rendimiento
- ⚠️ **Límites**: Respetar límites de consultas por minuto/hora de las APIs

### Seguridad
- Encriptación de datos sensibles
- Control de acceso por usuarios
- Auditoría de cambios
- Backups automáticos

### Reportes
- Estadísticas de interés por carrera
- Análisis de horarios preferidos
- Exportación a Excel/CSV
- Gráficos y visualizaciones

### Gestión de Estados y Workflow
- **Panel de control con indicadores visuales**: Badges de colores para cada estado
- **Botones de acción rápida**: Cambiar estado directamente desde la lista
- **Historial de estados**: Registro completo de transiciones con timestamps
- **Filtros dinámicos**: Ver solicitudes por estado, fecha, carrera, etc.
- **Kanban visual**: Vista de tablero con columnas por estado (opcional)
- **Notificaciones**: Alertas cuando una solicitud cambia de estado
- **Asignación de usuarios**: Asignar responsable para cada estado
- **Comentarios y notas**: Agregar observaciones en cada cambio de estado
- **Reportes de conversión**: Métricas de cuántas solicitudes pasan a cada estado
- **Automatización de estados**: Reglas para cambios automáticos (ej: después de X días)

### Sistema de Alertas en Pantalla de Inicio
- **🚨 Alertas críticas**: Solicitudes pendientes de atención por más de 24 horas
- **📅 Alertas de citas**: Citas agendadas para hoy o mañana
- **📞 Alertas de seguimiento**: Estudiantes que requieren contacto de seguimiento
- **⭐ Alertas de calificaciones**: Solicitudes sin calificación de interés completada
- **📊 Alertas de rendimiento**: KPIs que están por debajo del objetivo
- **👥 Alertas de usuarios**: Nuevos usuarios registrados, cambios de roles
- **🔔 Alertas del sistema**: Errores, advertencias, actualizaciones disponibles
- **📈 Alertas de tendencias**: Cambios significativos en las métricas

**Tipos de Alertas por Prioridad:**

**🔴 Alta Prioridad (Urgente)**
- Solicitudes pendientes por más de 48 horas
- Citas agendadas para hoy que aún no han sido atendidas
- Errores críticos del sistema
- Intentos fallidos de login (posible intrusión)

**🟡 Media Prioridad (Importante)**
- Solicitudes pendientes por más de 24 horas
- Citas agendadas para mañana
- Estudiantes sin calificación de interés
- KPIs bajo el objetivo semanal

**🟢 Baja Prioridad (Informativa)**
- Nuevos usuarios registrados
- Reportes generados
- Actualizaciones del sistema
- Resúmenes diarios de actividad

**Visualización de Alertas:**
- Banner superior con alertas críticas en rojo
- Panel lateral con alertas por prioridad
- Contador de alertas no leídas
- Opción para marcar como leído o descartar
- Historial de alertas archivadas

**Comportamiento de Alertas Pendientes (No Ignorables):**

**🔴 Alertas Críticas - NO SE PUEDEN CERRAR**
- No tienen botón "X" para cerrar
- Solo desaparecen cuando se resuelve el problema
- Se mantienen visibles hasta completar la acción requerida
- Ejemplo: "Solicitudes pendientes por más de 48 horas" - Solo desaparece cuando se atienden todas las solicitudes

**🟡 Alertas Importantes - CIERRE TEMPORAL**
- Tienen botón "X" para cerrar temporalmente
- Al cerrar, la alerta reaparece después de 1 hora
- Reaparece también al recargar la página o iniciar nueva sesión
- Solo desaparece permanentemente cuando se resuelve el problema
- El contador de alertas no leídas se mantiene actualizado
- Ejemplo: "Solicitudes sin calificación de interés" - Reaparece cada hora hasta completar las calificaciones

**🟢 Alertas Informativas - SE PUEDEN DESCARTAR**
- Tienen botón "X" para cerrar permanentemente
- Se archivan en historial de alertas
- No reaparecen automáticamente
- El usuario puede marcarlas como leídas o descartadas

**Mecanismos de Persistencia:**
- **Recordatorios automáticos**: Alertas importantes reaparecen periódicamente
- **Persistencia entre sesiones**: Alertas no resueltas se muestran al volver a iniciar sesión
- **Indicador de urgencia**: Color más intenso mientras más tiempo esté pendiente
- **Sonido de notificación**: Alerta sonora cuando reaparece una alerta importante
- **Aviso al intentar cerrar**: Mensaje "Esta alerta reaparecerá en 1 hora" al cerrar alertas importantes

**Flujo de Resolución de Alertas:**
1. Alerta aparece en pantalla según prioridad
2. Usuario hace clic en "Ver →" para ir a la sección correspondiente
3. Usuario completa la acción requerida
4. Sistema verifica que el problema esté resuelto
5. Alerta desaparece automáticamente
6. Si el usuario cierra la alerta sin resolver, reaparece después del tiempo configurado

### Integración Telefónica y Mensajería
- **📞 Botón de llamada directa**: Realizar llamadas telefónicas con un clic desde la aplicación
- **📱 Integración WhatsApp**: Enviar mensajes y hacer llamadas por WhatsApp Web API
- **🎤 Grabación de llamadas**: Registrar conversaciones para seguimiento (con consentimiento)
- **📝 Notas durante la llamada**: Campo para tomar notas mientras se habla con el candidato
- **📊 Historial de comunicaciones**: Registro de todas las llamadas y mensajes realizados
- **⏰ Recordatorios de llamadas**: Agenda automática para llamar en horarios preferidos
- **🔔 Notificaciones de respuestas**: Alertas cuando el candidato responde
- **📧 Integración de email**: Envío automático de correos de seguimiento
- **👥 Llamadas en masa**: Opción para llamar a múltiples candidatos (campañas)
- **📈 Métricas de contacto**: Estadísticas de llamadas exitosas, no contestadas, etc.

**Tecnologías de Integración Sugeridas:**
- **Twilio**: API para llamadas VOIP y SMS
- **WhatsApp Business API**: Para mensajería oficial
- **Plivo**: Alternativa a Twilio para llamadas y SMS
- **Vonage/Nexmo**: Servicios de comunicación en la nube
- **WebRTC**: Para llamadas directamente desde el navegador (sin plugin)

## Recomendaciones Adicionales para Enriquecer el Proyecto

### 🤖 Inteligencia Artificial y Machine Learning
- **Sistema de recomendación de carreras**: Basado en el perfil del estudiante, intereses y historial
  - Análisis de perfil: Evaluar intereses, habilidades, ubicación
  - Recomendación personalizada: Sugerir carreras según perfil
  - Explicación de recomendación: Por qué se recomienda cada carrera
  - Comparación de carreras: Tabla comparativa entre opciones
  - Tasa de éxito: Mostrar porcentaje de éxito en cada carrera
  - Test vocacional: Test interactivo para ayudar a decidir
- **Análisis predictivo de admisiones**: Predecir qué estudiantes tienen mayor probabilidad de matricularse
  - Predicción de matriculación: Probabilidad de matriculación
  - Puntuación de lead: Asignar puntaje a cada solicitud
  - Segmentación automática: Clasificar en grupos (alto, medio, bajo potencial)
  - Factores de influencia: Identificar qué factores más influyen
  - Alertas de abandono: Predecir qué estudiantes podrían abandonar
- **Chatbot inteligente**: Responder preguntas frecuentes automáticamente 24/7
  - Preguntas frecuentes: Responder preguntas comunes automáticamente
  - NLP: Procesamiento de lenguaje natural
  - Contexto conversacional: Recordar contexto de la conversación
  - Multicanal: Web, WhatsApp, Facebook Messenger
  - Transferencia a humano: Escalar a asesor cuando sea necesario
  - Aprendizaje continuo: Mejorar respuestas con el tiempo
- **Clasificación automática de leads**: Priorizar solicitudes según nivel de interés y perfil
  - Priorización automática: Asignar prioridad según IA
  - Rutas de comunicación: Sugerir mejor canal
  - Mejor momento para contactar: Sugerir horario óptimo
  - Script personalizado: Generar script de llamada adaptado
  - Segmentación por comportamiento: Agrupar por patrones similares
- **Detección de duplicados**: Identificar estudiantes que ya han solicitado anteriormente
- **Asistente de llamadas inteligente**:
  - Script dinámico: Guía de llamada que se adapta en tiempo real
  - Transcripción en tiempo real: Convertir voz a texto
  - Análisis de sentimiento: Detectar tono y emoción
  - Palabras clave: Destacar información importante
  - Sugerencias de respuestas: Proponer respuestas durante llamada
  - Resumen automático: Generar resumen al finalizar

### 📊 Dashboard Avanzado y Analytics
- **KPIs en tiempo real**: Tasa de conversión, tiempo de respuesta, solicitudes por día
- **Mapa de calor geográfico**: Visualizar de dónde provienen los estudiantes
- **Análisis de tendencias**: Comparar períodos (mes a mes, año a año)
- **Reportes personalizados**: Crear reportes a medida según necesidades del equipo
- **Alertas automáticas**: Notificar cuando se superan o bajan ciertos umbrales

### 📱 Portal para Estudiantes (Auto-servicio)
- **Formulario público**: Permitir que los estudiantes completen sus datos ellos mismos
  - URL accesible: Formulario disponible en web pública
  - Diseño responsive: Funciona en móvil, tablet y escritorio
  - Validación en tiempo real: Feedback inmediato al completar campos
  - Autocompletado DNI: Mismo sistema que el panel admin
  - Carga de documentos: Estudiantes pueden subir DNI, certificados, fotos
  - Previsualización: Ver datos antes de enviar
  - Confirmación por email: Recibir notificación al completar registro
  - Código de seguimiento: Generar código único para rastrear solicitud
- **Seguimiento de estado**: Estudiantes pueden ver el estado de su solicitud
  - Consulta por DNI: Ingresar DNI para ver estado
  - Consulta por código: Usar código de seguimiento
  - Historial de estados: Ver todos los cambios
  - Próximos pasos: Indicar qué debe hacer el estudiante
  - Documentos pendientes: Mostrar qué documentos faltan
  - Citas agendadas: Ver fecha y hora de entrevista
- **Subida de documentos**: Los estudiantes pueden subir sus documentos digitalmente
  - Tipos de documentos: DNI, certificados, fotos, otros
  - Validación de formato: Verificar tipo y tamaño
  - Almacenamiento seguro: Encriptación y control de acceso
  - Historial de versiones: Ver cambios y actualizaciones
- **Agenda de citas**: Los estudiantes pueden programar sus propias entrevistas
  - Calendario interactivo: Ver horarios disponibles
  - Selección de horario: Elegir fecha y hora conveniente
  - Confirmación inmediata: Recibir confirmación de cita
  - Reprogramación: Cambiar cita si hay disponibilidad
  - Cancelación: Cancelar con anticipación
- **Recordatorios automáticos**: Enviar recordatorios de citas y documentación pendiente
  - Notificaciones por email: Recordatorios de citas y plazos
  - Notificaciones por SMS: Alertas críticas
  - Notificaciones por WhatsApp: Mensajes de seguimiento
- **Área personal del estudiante**:
  - Perfil: Ver y editar información personal
  - Documentos: Subir, ver y descargar documentos
  - Historial de comunicaciones: Ver llamadas, mensajes, emails
  - Notificaciones: Recibir alertas de cambios
  - Calendario: Ver fechas importantes
  - Mensajes: Chat directo con asesores
  - Firma digital: Firmar documentos en línea
  - Encuestas: Completar encuestas de satisfacción

### 📄 Digitalización de Documentos
- **Escaneo con OCR**: Escanear DNI y extraer datos automáticamente
- **Cámara integrada**: Capturar fotos de documentos desde móvil o webcam
- **Firma digital**: Permitir firmar documentos digitalmente
- **Almacenamiento en la nube**: Guardar todos los documentos de forma segura
- **Validación de documentos**: Verificar autenticidad de documentos subidos

### 🔗 Integraciones con Sistemas Externos
- **CRM de SENATI**: Sincronizar con el sistema de gestión de relaciones actual
- **Sistema académico**: Integrar con el sistema de matrícula de SENATI
- **Google Calendar**: Sincronizar citas con calendarios del equipo
- **Microsoft 365**: Integración con Outlook, Teams y SharePoint
- **Pagos online**: Permitir pagos de inscripciones o reservas online

### 🎯 Gamificación y Motivación del Equipo
- **Ranking de asesores**: Mostrar qué asesor ha contactado más estudiantes
- **Logros y badges**: Reconocer logros del equipo (100 llamadas, 50 matriculados, etc.)
- **Competencias amigables**: Crear competencias entre equipos para mejorar rendimiento
- **Métricas individuales**: Cada asesor puede ver sus propias estadísticas

### 📞 Centro de Contacto (Call Center)
- **Marcador predictivo**: Llamar automáticamente a múltiples números en secuencia
- **IVR (Interactive Voice Response)**: Sistema de respuesta de voz automatizado
- **Colas de llamadas**: Distribuir llamadas entre múltiples asesores
- **Grabación de calidad**: Monitorear y mejorar calidad de atención
- **Script de llamadas**: Guía interactiva durante la llamada

### 🔔 Sistema de Notificaciones Multicanal
- **Notificaciones push**: Alertas en tiempo real en navegador y móvil
- **SMS masivos**: Enviar recordatorios por SMS a estudiantes
- **Email automatizado**: Secuencias de emails de seguimiento
- **Notificaciones en app**: Alertas internas para el equipo
- **Botones de acción rápida**: Responder directamente desde notificaciones

### 🔒 Seguridad Avanzada
- **Autenticación 2FA**: Doble factor de autenticación para usuarios
  - 2FA con SMS: Código por mensaje de texto
  - 2FA con App: Google Authenticator, Authy, Microsoft Authenticator
  - 2FA con Email: Código al correo electrónico
  - 2FA con Hardware: YubiKey, tokens físicos
  - Biometría: Huella digital, reconocimiento facial
  - 2FA condicional: Requerir solo en situaciones de riesgo
- **Roles y permisos granulares**: Control preciso de quién puede hacer qué
  - Permisos por módulo: Controlar acceso a cada sección
  - Permisos por acción: Ver, crear, editar, eliminar individualmente
  - Permisos por dato: Restringir acceso a campos específicos
  - Permisos temporales: Acceso por tiempo limitado
  - Delegación temporal: Permitir delegar permisos
  - Jerarquía de aprobación: Requerir aprobación para acciones críticas
- **Logs de auditoría detallados**: Registro de todas las acciones
  - Registro completo: Todas las acciones del sistema
  - Usuario responsable: Quién realizó cada acción
  - Fecha y hora: Timestamp preciso
  - IP de origen: Desde dónde se realizó
  - Tipo de acción: Crear, editar, eliminar, ver, exportar
  - Filtros de auditoría: Por usuario, tipo, fecha, módulo
- **Encriptación end-to-end**: Máxima seguridad en datos sensibles
  - Encriptación en tránsito: TLS 1.3 con certificados válidos
  - Encriptación en reposo: AES-256 para base de datos
  - Encriptación de campos sensibles: Campos específicos encriptados
  - Key management: Gestión segura de llaves
  - Rotation de llaves: Rotación periódica
- **Backups geográficos**: Copias de seguridad en múltiples ubicaciones
  - Backups automáticos: Copias diarias, semanales, mensuales
  - Backups incrementales: Solo cambios desde último backup
  - Backups geográficos: Copias en múltiples ubicaciones
  - Encriptación de backups: Backups encriptados
  - Testing de backups: Verificar integridad periódicamente
  - Disaster recovery plan: Plan de recuperación de desastres
- **Protección contra ataques**:
  - CSRF protection: Tokens para prevenir ataques
  - XSS protection: Sanitización de entradas
  - SQL Injection protection: Prepared statements
  - File upload protection: Validación de archivos
  - Rate limiting: Limitar peticiones por IP
  - DDoS protection: Protección contra ataques DDoS
- **Control de acceso por red**:
  - Whitelist de IPs: Solo permitir acceso desde IPs específicas
  - Blacklist de IPs: Bloquear IPs sospechosas
  - Geo-fencing: Restringir acceso por ubicación
  - VPN obligatoria: Requerir VPN para acceso externo
- **Gestión de identidad (IAM)**:
  - Single Sign-On (SSO): Integración con SSO corporativo
  - LDAP/Active Directory: Integración con directorios
  - OAuth 2.0 / OpenID Connect: Autenticación estándar
  - SAML: Integración con proveedores de identidad
  - Social login: Login con Google, Microsoft
- **Protección de datos y privacidad**:
  - Data masking: Enmascarar datos sensibles en logs
  - Data retention policy: Política de retención
  - Right to be forgotten: Eliminar datos bajo solicitud
  - Consent management: Gestión de consentimientos
  - GDPR compliance: Cumplimiento con GDPR
  - Local compliance: Cumplimiento con leyes locales

### 📈 Análisis de Satisfacción
- **Encuestas post-contacto**: Evaluar satisfacción del estudiante
- **NPS (Net Promoter Score)**: Medir lealtad y recomendación
- **Análisis de sentimiento**: Evaluar tono de comunicaciones
- **Feedback continuo**: Permitir sugerencias y quejas de estudiantes
- **Mejora iterativa**: Usar datos para mejorar procesos constantemente

### 🌐 Soporte Multiidioma
- **Español e inglés**: Para estudiantes internacionales
- **Quechua u otros idiomas regionales**: Para mayor inclusión
- **Traducción automática**: De chats y mensajes
- **Adaptación cultural**: Formatos y términos según región

### 📦 Implementación por Fases (Roadmap)

**Fase 1 - MVP (Mínimo Producto Viable) - 4-6 semanas**
- Formulario digital básico
- Autocompletado con DNI
- Gestión básica de estados
- Exportación a Excel

**Fase 2 - Integración Telefónica - 2-3 semanas adicionales**
- Botón de llamada
- Integración WhatsApp
- Historial de comunicaciones
- Notas durante llamadas

**Fase 3 - Dashboard y Analytics - 2-3 semanas adicionales**
- Dashboard con KPIs
- Reportes básicos
- Filtros avanzados
- Gráficos de conversión

**Fase 4 - Portal Estudiantes - 3-4 semanas adicionales**
- Formulario público
- Seguimiento de estado
- Subida de documentos
- Recordatorios automáticos

**Fase 5 - AI y Automatización - 4-6 semanas adicionales**
- Recomendación de carreras
- Chatbot básico
- Análisis predictivo
- Automatización de workflows

**Fase 6 - Integraciones Avanzadas - 3-4 semanas adicionales**
- Integración CRM SENATI
- Sincronización calendarios
- Pagos online
- Firma digital

## Próximos Pasos

1. **Selección de plataforma**: Evaluar qué opción mejor se adapta a las necesidades
2. **Diseño de base de datos**: Definir estructura y relaciones
3. **Desarrollo del frontend**: Crear interfaz intuitiva
4. **Desarrollo del backend**: Implementar lógica y API
5. **Pruebas**: Validar funcionalidad y rendimiento
6. **Despliegue**: Instalar en producción
7. **Capacitación**: Entrenar al personal en el uso del sistema

## Estimación de Tiempos

- **Opción 1 (Web)**: 4-6 semanas
- **Opción 2 (Móvil)**: 6-8 semanas
- **Opción 3 (Escritorio)**: 3-4 semanas

## Recursos Necesarios

- Desarrollador frontend
- Desarrollador backend
- Diseñador UX/UI (especial énfasis en botones de estado y workflow)
- Servidor de base de datos
- Dominio y hosting (si es web)
- **Servicio de telefonía**: Cuenta en Twilio, Plivo o Vonage
- **WhatsApp Business API**: Cuenta verificada de WhatsApp Business
- **Números telefónicos**: Adquisición de números locales para llamadas
- **Storage adicional**: Para grabaciones de llamadas (si se habilita)
- **API de consulta DNI**: Suscripción a API Perú, PeruAPI o RENIEC

## Prototipo de Interfaz (Sugerencia)

### Vista de Inicio con Alertas
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 🔔 [5]  👤 Juan Pérez  [Perfil ▼]  [Cerrar Sesión]                      │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ 🔴 ALERTAS CRÍTICAS (3)                                                  │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ ⚠️ 5 solicitudes pendientes por más de 48 horas [Ver →]              │ │
│ │    (No se puede cerrar - Debe atenderse para desaparecer)            │ │
│ │ 📅 3 citas agendadas para hoy sin atender [Ver →]                     │ │
│ │    (No se puede cerrar - Debe atenderse para desaparecer)            │ │
│ │ 🔧 Error de conexión con API de DNI [Ver →]                          │ │
│ │    (No se puede cerrar - Debe resolverse para desaparecer)           │ │
│ │ [Ver todas las alertas críticas]                                      │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🟡 ALERTAS IMPORTANTES (2)                                               │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ ⭐ 12 solicitudes sin calificación de interés [Ver →]          [X]   │ │
│ │    (Reaparecerá en 1 hora si no se resuelve)                         │ │
│ │ 📊 Tasa de conversión esta semana: 75% (objetivo: 80%) [Ver →] [X]  │ │
│ │    (Reaparecerá en 1 hora si no se resuelve)                         │ │
│ │ [Ver todas las alertas importantes]                                   │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🟢 INFORMACIÓN (0)                                                       │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ No hay alertas informativas pendientes                                │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│ 📊 RESUMEN DEL DÍA                                                      │
│                                                                         │
│ ┌───────────────┐ ┌───────────────┐ ┌───────────────┐ ┌───────────────┐ │
│ │ 1,234         │ │   456         │ │    89%        │ │   234         │ │
│ │ Solicitudes   │ │   Matriculados│ │ Conversión    │ │  Llamadas Hoy │ │
│ │ +12 hoy       │ │ +8 hoy        │ │ +2% vs ayer   │ │ +15 vs ayer   │ │
│ └───────────────┘ └───────────────┘ └───────────────┘ └───────────────┘ │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│ 📋 ACCESOS RÁPIDOS                                                       │
│ [📝 Nueva Solicitud]  [📞 Realizar Llamadas]  [📊 Ver Reportes]         │
│ [👥 Ver Usuarios]  [⚙️ Configuración]  [📅 Agenda de Citas]             │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

### Vista de Lista de Solicitudes
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 🔍 Buscar  [Filtro por Estado: ▼]  [Exportar]  [+ Nuevo]  [📞 Llamadas]│
├─────────────────────────────────────────────────────────────────────────┤
│ Nombre          | Carrera    | Celular      | Estado      | Acciones    │
├─────────────────────────────────────────────────────────────────────────┤
│ Juan Pérez      | Mecánica   | 987654321    | 📋 Pendiente | [📞][✅][🔍]│
│ María Gómez     | Electricidad| 912345678  | ⭐ Calificado| [📞][📅][❌] │
│ Carlos López    | Informática| 998877665   | 🎓 Matriculado| [📞][Ver]   │
└─────────────────────────────────────────────────────────────────────────┘
```

### Vista de Formulario con Autocompletado DNI
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 📝 NUEVA SOLICITUD - FICHA DE DATOS SENATI                              │
├─────────────────────────────────────────────────────────────────────────┤
│ 🔍 INGRESAR DNI                                                          │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ 🆔 DNI: [__________]  [🔍 Consultar]                                 │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ⏳ Cargando datos... (spinning) ✅ Datos encontrados                    │
├─────────────────────────────────────────────────────────────────────────┤
│ 👤 DATOS PERSONALES (Autocompletados)                                    │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Tipo de documento: [DNI ▼]  (automático)                             │ │
│ │ Nombre: [Juan Carlos] ✓                                               │ │
│ │ Apellido Paterno: [Pérez] ✓                                           │ │
│ │ Apellido Materno: [García] ✓                                          │ │
│ │ Fecha de nacimiento: [15/03/2005] ✓                                   │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📱 CONTACTO (Completar manualmente)                                      │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Número de celular: [987654321]                                        │ │
│ │ Correo electrónico: [juan.perez@gmail.com ▼]                          │ │
│ │ Número de apoderado: [_________]                                      │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📍 UBICACIÓN (Autocompletado si disponible)                              │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Departamento: [Lima ▼] ✓                                             │ │
│ │ Provincia: [Lima ▼] ✓                                                │ │
│ │ Distrito: [San Miguel ▼] ✓                                           │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🎓 INFORMACIÓN ACADÉMICA (Completar manualmente)                         │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Colegio: [_________________]                                         │ │
│ │ Año/grado: [5to ▼]                                                   │ │
│ │ Carrera de interés: [Mecánica Automotriz ▼]                           │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ⭐ PREFERENCIAS                                                          │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Medio de contacto: [☑ Llamada] [☑ WhatsApp]                          │ │
│ │ Horario: [☑ La V de 08:00 a.m. a 2:00 p.m.]                          │ │
│ │ Interés en SENATI: [1][2][3][4][5] * (OBLIGATORIO)                  │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ⚠️ Campos marcados con * son obligatorios                                │
│                                                                         │
│ [💾 Guardar]  [🔄 Limpiar]  [❌ Cancelar]                                │
└─────────────────────────────────────────────────────────────────────────┘
```

### Vista de Detalle con Opciones de Contacto
```
┌─────────────────────────────────────────────────────────────────────────┐
│ 👤 Juan Pérez - Mecánica - 📋 Pendiente                                  │
├─────────────────────────────────────────────────────────────────────────┤
│ 📱 Celular: 987654321                                                    │
│ 📧 Email: juan.perez@gmail.com                                          │
│ 📍 Lima, San Miguel                                                      │
├─────────────────────────────────────────────────────────────────────────┤
│ 📞 ACCIONES DE CONTACTO                                                  │
│ [📞 Llamar ahora]  [💬 WhatsApp]  [📧 Enviar email]  [📅 Agendar llamada]│
├─────────────────────────────────────────────────────────────────────────┤
│ 📝 NOTAS DE LA LLAMADA                                                   │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │                                                                     │ │
│ │ [Agregar nota...]                                                   │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
├─────────────────────────────────────────────────────────────────────────┤
│ 📊 HISTORIAL DE COMUNICACIONES                                           │
│ • 30/10/2026 - Llamada telefónica - Exitosa                             │
│ • 28/10/2026 - WhatsApp enviado - Leído                                  │
│ • 25/10/2026 - Email enviado - Sin respuesta                            │
└─────────────────────────────────────────────────────────────────────────┘
```

### Botones de Estado en Detalle
- **Pendiente** → Botones: [Recibir] [Rechazar]
- **Recibido** → Botones: [En Revisión] [Rechazar]
- **En Revisión** → Botones: [Calificar] [📞 Contactar] [Rechazar]
- **Calificado** → Botones: [📞 Contactar] [Agendar] [Rechazar]
- **Contactado** → Botones: [Agendar] [Matricular] [Pausar]
- **Agendado** → Botones: [Matricular] [Reprogramar] [Cancelar]

### Flujo de Trabajo con Llamadas
1. **Ver lista de solicitudes pendientes**
2. **Seleccionar candidato y hacer clic en [📞 Llamar]**
3. **Sistema marca automáticamente el número** (abre ventana de llamada en navegador)
4. **Durante la llamada**:
   - Ver información del candidato en pantalla
   - Tomar notas en tiempo real
   - Marcar checkboxes de verificación (interés confirmado, documentación completa, etc.)
5. **Al finalizar la llamada**:
   - Guardar notas automáticamente
   - Cambiar estado a "Contactado" o "Pendiente seguimiento"
   - Programar recordatorio si es necesario
6. **Seguimiento automático**:
   - Si no responde, programar nueva llamada
   - Si confirma interés, agendar entrevista
   - Enviar WhatsApp de confirmación
