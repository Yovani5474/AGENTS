# Diseño de Interfaz - SENATI Digital

## Sistema de Diseño

### Paleta de Colores

**Colores Primarios**
- Azul SENATI: `#003366` (Color institucional)
- Azul Claro: `#0066CC` (Acciones principales)
- Blanco: `#FFFFFF` (Fondos)
- Gris Claro: `#F5F5F5` (Fondos secundarios)

**Colores de Estado**
- Éxito: `#28A745` (Verde)
- Advertencia: `#FFC107` (Amarillo)
- Error: `#DC3545` (Rojo)
- Información: `#17A2B8` (Cian)

**Colores de Alertas**
- Crítico: `#D32F2F` (Rojo oscuro)
- Importante: `#F57C00` (Naranja)
- Informativo: `#1976D2` (Azul)

**Colores de Estados de Solicitud**
- Pendiente: `#6C757D` (Gris)
- Recibido: `#17A2B8` (Cian)
- En Revisión: `#FFC107` (Amarillo)
- Calificado: `#28A745` (Verde)
- Contactado: `#007BFF` (Azul)
- Agendado: `#6F42C1` (Púrpura)
- Matriculado: `#003366` (Azul oscuro)
- Rechazado: `#DC3545` (Rojo)
- Pausado: `#6C757D` (Gris)

### Tipografía

**Fuentes**
- Primaria: 'Inter', 'Roboto', sans-serif
- Títulos: 'Montserrat', sans-serif (opcional)

**Tamaños**
- H1: 32px (Títulos principales)
- H2: 24px (Subtítulos)
- H3: 20px (Secciones)
- Body: 16px (Texto normal)
- Small: 14px (Texto pequeño)
- XSmall: 12px (Texto muy pequeño)

**Pesos**
- Light: 300
- Regular: 400
- Medium: 500
- Semibold: 600
- Bold: 700

### Espaciado

**Escala de espaciado**
- xs: 4px
- sm: 8px
- md: 16px
- lg: 24px
- xl: 32px
- xxl: 48px

### Bordes y Sombras

**Bordes**
- Radius: 8px (estándar)
- Radius Large: 12px (tarjetas)
- Radius Small: 4px (botones pequeños)

**Sombras**
- Small: `0 2px 4px rgba(0,0,0,0.1)`
- Medium: `0 4px 8px rgba(0,0,0,0.12)`
- Large: `0 8px 16px rgba(0,0,0,0.14)`

## Componentes UI

### 1. Botones

**Botón Primario**
```
┌─────────────────────┐
│  [ICON] Guardar     │
└─────────────────────┘
- Color: Azul SENATI (#003366)
- Texto: Blanco
- Hover: #004080
- Disabled: Gris
```

**Botón Secundario**
```
┌─────────────────────┐
│  [ICON] Cancelar    │
└─────────────────────┘
- Color: Blanco
- Borde: Azul SENATI
- Texto: Azul SENATI
- Hover: Fondo gris claro
```

**Botón de Acción**
```
┌─────────────────────┐
│  [📞] Llamar        │
└─────────────────────┘
- Color: Verde (#28A745)
- Texto: Blanco
- Icono: Acción específica
```

### 2. Campos de Formulario

**Input de Texto**
```
┌─────────────────────────────────────┐
│ Nombre completo *                    │
└─────────────────────────────────────┘
- Label arriba
- Placeholder gris claro
- Borde gris
- Focus: Borde azul
- Error: Borde rojo + mensaje
```

**Select**
```
┌─────────────────────────────────────┐
│ Carrera de interés *         ▼     │
└─────────────────────────────────────┘
- Flecha dropdown
- Lista desplegable
- Búsqueda en lista (opcional)
```

**Radio Buttons**
```
○ Opción 1
● Opción 2 (seleccionado)
○ Opción 3
- Círculo personalizado
- Color seleccionado: Azul
```

**Checkbox**
```
☑ Opción 1 (marcado)
☐ Opción 2 (no marcado)
- Cuadrado personalizado
- Color marcado: Azul
```

**Calificación (1-5)**
```
Interés en SENATI *:  ★★★☆☆
                        1 2 3 4 5
- Estrellas interactivas
- Color seleccionado: Amarillo
- Color no seleccionado: Gris
```

### 3. Alertas

**Alerta Crítica (No Ignorable)**
```
┌─────────────────────────────────────────────┐
│ ⚠️ 5 solicitudes pendientes por más de 48h  │
│    (No se puede cerrar - Debe atenderse)    │
│ [Ver →]                                    │
└─────────────────────────────────────────────┘
- Fondo: Rojo claro (#FFF5F5)
- Borde: Rojo (#D32F2F)
- Icono: Triángulo
- Sin botón X
```

**Alerta Importante (Cierre Temporal)**
```
┌─────────────────────────────────────────────┐
│ ⭐ 12 solicitudes sin calificación [Ver →] [X]│
│    (Reaparecerá en 1 hora si no se resuelve) │
└─────────────────────────────────────────────┘
- Fondo: Naranja claro (#FFF3E0)
- Borde: Naranja (#F57C00)
- Icono: Estrella
- Botón X visible
```

**Alerta Informativa (Descartable)**
```
┌─────────────────────────────────────────────┐
│ ℹ️ Nuevo usuario registrado [Ver →] [X]      │
└─────────────────────────────────────────────┘
- Fondo: Azul claro (#E3F2FD)
- Borde: Azul (#1976D2)
- Icono: Info
- Botón X visible
```

### 4. Badges de Estado

```
📋 Pendiente    (Gis: #6C757D)
✅ Recibido     (Cian: #17A2B8)
🔍 En Revisión  (Amarillo: #FFC107)
⭐ Calificado   (Verde: #28A745)
📞 Contactado   (Azul: #007BFF)
📅 Agendado     (Púrpura: #6F42C1)
🎓 Matriculado  (Azul oscuro: #003366)
❌ Rechazado    (Rojo: #DC3545)
⏸️ Pausado      (Gris: #6C757D)
```

### 5. Tarjetas

**Tarjeta de Estudiante**
```
┌──────────────────────────────────────────┐
│ 👤 Juan Pérez                            │
│ Mecánica Automotriz                     │
│ 987654321 | Lima, San Miguel            │
│                                          │
│ Estado: ⭐ Calificado                    │
│                                          │
│ [📞 Llamar] [💬 WhatsApp] [📧 Email]    │
└──────────────────────────────────────────┘
- Fondo: Blanco
- Sombra: Medium
- Borde radius: 12px
- Hover: Sombra Large
```

**Tarjeta KPI**
```
┌──────────────────┐
│ 1,234            │
│ Solicitudes      │
│ +12 hoy ↑        │
└──────────────────┘
- Fondo: Blanco
- Borde radius: 8px
- Número grande (32px)
- Etiqueta pequeña (14px)
- Indicador de cambio
```

### 6. Tablas

**Tabla de Solicitudes**
```
┌─────────────────────────────────────────────────────────┐
│ Nombre        │ Carrera    │ Estado       │ Acciones     │
├─────────────────────────────────────────────────────────┤
│ Juan Pérez    │ Mecánica  │ ⭐ Calificado│ [📞][✏️][🗑️]│
│ María Gómez   │ Electrici │ 📋 Pendiente │ [📞][✏️][🗑️]│
│ Carlos López  │ Informática│ 🎓 Matriculad│ [📞][✏️][🗑️]│
└─────────────────────────────────────────────────────────┘
- Encabezado: Fondo gris claro
- Filas: Alternar colores (striped)
- Hover: Fondo azul muy claro
- Ordenable: Flechas en encabezado
- Paginación abajo
```

### 7. Modal

```
┌────────────────────────────────────────────────────┐
│  ┌──────────────────────────────────────────────┐ │
│  │  ┌────────────────────────────────────────┐  │ │
│  │  │                                        │  │ │
│  │  │         Contenido del Modal            │  │ │
│  │  │                                        │  │ │
│  │  │                                        │  │ │
│  │  └────────────────────────────────────────┘  │ │
│  │                                                │ │
│  │  [Cancelar]         [Guardar]                  │ │
│  └──────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────┘
- Overlay: Fondo negro con 50% opacidad
- Modal: Fondo blanco, centrado
- Borde radius: 12px
- Animación: Fade in/scale
```

### 8. Sidebar (Menú Lateral)

```
┌──────────┐
│ LOGO     │
├──────────┤
│ 🏠 Inicio│
│ 📋 Solic │
│ 📞 Comms │
│ 📊 Reps  │
│ ⚙️ Conf  │
├──────────┤
│ 👤 Perfil│
│ 🚪 Salir │
└──────────┘
- Fondo: Azul oscuro (#003366)
- Texto: Blanco
- Item seleccionado: Fondo más claro
- Hover: Fondo ligeramente más claro
- Iconos: Blancos
```

## Prototipos de Pantallas

### 1. Pantalla de Login

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                                                             │
│                    [LOGO SENATI]                           │
│                                                             │
│                PANEL DE ADMINISTRACIÓN                       │
│                                                             │
│               Sistema de Gestión de Estudiantes              │
│                                                             │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Usuario                                        ┌────────┐ │
│                                                 │  👤    │ │
│  ┌─────────────────────────────────────────┐    └────────┘ │
│  │                                         │              │
│  └─────────────────────────────────────────┘              │
│                                                             │
│  Contraseña                                    ┌────────┐ │
│                                                 │  👁️    │ │
│  ┌─────────────────────────────────────────┐    └────────┘ │
│  │                                         │              │
│  └─────────────────────────────────────────┘              │
│                                                             │
│  [☑] Recordarme                                             │
│                                                             │
│                    [INICIAR SESIÓN]                        │
│                                                             │
│              ¿Olvidaste tu contraseña?                     │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 2. Dashboard Principal

```
┌─────────────────────────────────────────────────────────────────────────┐
│ LOGO     DASHBOARD                    🔔 [5]  👤 Admin  [Config ▼] [Salir]│
├──────────────────┬──────────────────────────────────────────────────────────┤
│                  │  📊 DASHBOARD PRINCIPAL                                │
│ 🏠 Inicio        │                                                          │
│ 📋 Solicitudes   │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐  │
│ 📞 Comunicaciones│  │  1,234   │ │   456    │ │   89%    │ │   234    │  │
│ 📊 Reportes      │  │Solicitudes│ │Matriculad│ │Conversión│ │Llamadas  │  │
│ ⚙️ Configuración │  │  +12 hoy │ │  +8 hoy  │ │  +2%    │ │  +15    │  │
│                  │  └──────────┘ └──────────┘ └──────────┘ └──────────┘  │
│ 👤 Perfil        │                                                          │
│ 🚌 Salir         │  ┌─────────────────────────────────────────────────┐  │
│                  │  │ 🔴 ALERTAS CRÍTICAS (3)                         │  │
│                  │  │ ⚠️ 5 solicitudes pendientes por más de 48h [Ver→]│  │
│                  │  │ 📅 3 citas agendadas para hoy sin atender [Ver→] │  │
│                  │  └─────────────────────────────────────────────────┘  │
│                  │                                                          │
│                  │  ┌─────────────────────────────────────────────────┐  │
│                  │  │ 🟡 ALERTAS IMPORTANTES (2)                       │  │
│                  │  │ ⭐ 12 solicitudes sin calificación [Ver→] [X]   │  │
│                  │  │ 📊 Tasa de conversión: 75% (objetivo: 80%) [X]  │  │
│                  │  └─────────────────────────────────────────────────┘  │
│                  │                                                          │
│                  │  📋 ACCESOS RÁPIDOS                                    │
│                  │  [📝 Nueva] [📞 Llamar] [📊 Reportes]               │
└──────────────────┴──────────────────────────────────────────────────────────┘
```

### 3. Lista de Solicitudes

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 🔍 [Buscar...]  [Estado ▼]  [Carrera ▼]  [+ Nueva]  [Exportar]        │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Nombre          │ Carrera    │ Estado       │ Prioridad │ Acciones    │ │
│ ├─────────────────────────────────────────────────────────────────────┤ │
│ │ Juan Pérez      │ Mecánica   │ ⭐ Calificado│ 🔴 Alta   │ [📞][✏️][🗑️]│ │
│ │ 987654321       │            │             │            │             │ │
│ │ Lima, San Miguel│            │             │            │             │ │
│ ├─────────────────────────────────────────────────────────────────────┤ │
│ │ María Gómez     │ Electrici │ 📋 Pendiente│ 🟡 Media   │ [📞][✏️][🗑️]│ │
│ │ 912345678       │            │             │            │             │ │
│ │ Lima, Miraflores│            │             │            │             │ │
│ ├─────────────────────────────────────────────────────────────────────┤ │
│ │ Carlos López    │ Informática│ 🎓 Matriculad│ 🟢 Baja    │ [📞][✏️][🗑️]│ │
│ │ 998877665       │            │             │            │             │ │
│ │ Lima, Surco     │            │             │            │             │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ Mostrando 1-10 de 1,234  ◀ 1 2 3 ... 124 ▶                              │
└─────────────────────────────────────────────────────────────────────────┘
```

### 4. Formulario de Nueva Solicitud

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 📝 NUEVA SOLICITUD                                [← Volver] [Guardar]  │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ 🔍 CONSULTAR DNI                                                        │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ 🆔 DNI: [__________]  [🔍 Consultar]                              │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 👤 DATOS PERSONALES                                                     │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Tipo de documento: [DNI ▼]  (automático)                            │ │
│ │ Nombre: [Juan Carlos] ✓                                             │ │
│ │ Apellido Paterno: [Pérez] ✓                                         │ │
│ │ Apellido Materno: [García] ✓                                        │ │
│ │ Fecha de nacimiento: [15/03/2005] ✓                                 │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📱 CONTACTO                                                              │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Número de celular: [987654321] *                                    │ │
│ │ Correo electrónico: [juan.perez@gmail.com ▼]                         │ │
│ │ Número de apoderado: [_________]                                     │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📍 UBICACIÓN                                                            │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Departamento: [Lima ▼] ✓                                            │ │
│ │ Provincia: [Lima ▼] ✓                                               │ │
│ │ Distrito: [San Miguel ▼] ✓                                          │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🎓 INFORMACIÓN ACADÉMICA                                                 │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Colegio: [_________________]                                        │ │
│ │ Año/grado: [5to ▼]                                                   │ │
│ │ Carrera de interés: [Mecánica Automotriz ▼] *                       │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ⭐ PREFERENCIAS                                                          │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Medio de contacto: [☑ Llamada] [☑ WhatsApp]                         │ │
│ │ Horario: [☑ 08:00 a.m. - 2:00 p.m.]                                 │ │
│ │ Interés en SENATI: ★★★★☆ * (1=Muy bajo, 5=Muy alto)                │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ⚠️ Campos marcados con * son obligatorios                               │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

### 5. Detalle de Estudiante

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 👤 Juan Pérez - Mecánica Automotriz               [← Volver] [✏️ Editar]│
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ 📋 INFORMACIÓN PERSONAL                                                  │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ DNI: 70123456               Tipo: DNI                                │ │
│ │ Nombre: Juan Carlos         Fecha Nac: 15/03/2005                    │ │
│ │ Apellidos: Pérez García                                              │ │
│ │ Celular: 987654321           Email: juan.perez@gmail.com             │ │
│ │ Apoderado: ________________                                          │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📍 UBICACIÓN                                                            │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Lima, San Miguel, Perú                                              │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🎓 INFORMACIÓN ACADÉMICA                                                 │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Colegio: Colegio Nacional                                             │ │
│ │ Año/Grado: 5to de Secundaria                                        │ │
│ │ Carrera de interés: Mecánica Automotriz                              │ │
│ │ Nivel de interés: ★★★★☆ (4/5)                                       │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📞 ACCIONES DE CONTACTO                                                  │
│ [📞 Llamar ahora]  [💬 WhatsApp]  [📧 Enviar email]  [📅 Agendar cita] │
│                                                                         │
│ 📊 ESTADO Y SEGUIMIENTO                                                  │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Estado actual: ⭐ Calificado                                         │ │
│ │ Asignado a: María Gómez (Asesor)                                    │ │
│ │ Prioridad: 🔴 Alta                                                  │ │
│ │ Código de seguimiento: SEN-2024-12345                               │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📝 NOTAS Y COMENTARIOS                                                   │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ [+ Agregar nota]                                                    │ │
│ │                                                                     │ │
│ │ • 30/10/2024 - María Gómez:                                       │ │
│ │   Estudiante muy interesado, respondió bien a la llamada.           │ │
│ │                                                                     │ │
│ │ • 28/10/2024 - Sistema:                                           │ │
│ │   Solicitud creada desde formulario público.                        │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📊 HISTORIAL DE COMUNICACIONES                                           │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ [Ver historial completo →]                                          │ │
│ │ • 30/10/2024 - Llamada telefónica (5 min) - Exitosa                │ │
│ │ • 28/10/2024 - WhatsApp enviado - Leído                            │ │
│ │ • 25/10/2024 - Email enviado - Sin respuesta                        │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📄 DOCUMENTOS                                                           │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ [+ Subir documento]                                                 │ │
│ │ • DNI escaneado.pdf [📥] [✅ Verificado]                            │ │
│ │ • Certificado de estudios.pdf [📥] [⏳ Pendiente]                    │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

### 6. Panel de Llamadas

```
┌─────────────────────────────────────────────────────────────────────────┐
│ 📞 CENTRO DE LLAMADAS                              [← Volver] [Finalizar]│
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│ 👤 ESTUDIANTE                                                           │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Juan Pérez - Mecánica Automotriz                                    │ │
│ │ 987654321 | Lima, San Miguel                                        │ │
│ │ Nivel de interés: ★★★★☆                                             │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📞 ACCIÓN DE LLAMADA                                                     │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ [📞 Llamar ahora]  [💬 WhatsApp]  [📧 Enviar email]                 │ │
│ │ Estado: Esperando para llamar                                        │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📝 NOTAS DURANTE LA LLAMADA                                              │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │                                                                     │ │
│ │                                                                     │ │
│ │                                                                     │ │
│ │ [Escribir notas...]                                                 │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ ✅ CHECKLIST DE VERIFICACIÓN                                            │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ ☑ Confirmó interés en SENATI                                       │ │
│ │ ☐ Tiene documentación completa                                      │ │
│ │ ☐ Puede asistir a entrevista presencial                             │ │
│ │ ☐ Tiene apoyo familiar para matricularse                            │ │
│ │ ☐ Conoce los requisitos de la carrera                              │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 🎯 ACCIONES POSTERIORES                                                 │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Cambiar estado a:                                                   │ │
│ │ [📞 Contactado] [📅 Agendar cita] [⭐ Calificar] [❌ Rechazar]    │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
│ 📊 DURACIÓN DE LLAMADA                                                  │
│ ┌─────────────────────────────────────────────────────────────────────┐ │
│ │ Tiempo transcurrido: 00:00:00                                      │ │
│ │ Promedio: 4:32 minutos                                             │ │
│ └─────────────────────────────────────────────────────────────────────┘ │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

## Responsive Design

### Breakpoints

- **Mobile**: < 576px
- **Tablet**: 576px - 992px
- **Desktop**: 992px - 1200px
- **Large Desktop**: > 1200px

### Adaptaciones Mobile

- Sidebar colapsable (hamburguesa)
- Tablas con scroll horizontal
- Grid de 1 columna
- Modal con ancho 90%
- Campos de texto full width
- Botones stackeados verticalmente

## Accesibilidad

- Contraste WCAG AA (mínimo 4.5:1)
- Navegación por teclado
- ARIA labels en inputs
- Alt text en imágenes
- Focus visible en elementos interactivos
- Screen reader friendly

## Animaciones

- Fade in: 300ms
- Slide in: 300ms
- Scale: 200ms
- Hover: 150ms
- Transiciones suaves en todas las interacciones
