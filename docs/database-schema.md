# Esquema de Base de Datos - SENATI Digital

## Resumen
Este documento describe el esquema de base de datos para el sistema de digitalización de fichas de datos SENATI.

## Tablas Principales

### 1. users (Usuarios del sistema)
```sql
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('super_admin', 'admin', 'advisor', 'auditor')),
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    last_login TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INTEGER REFERENCES users(id),
    updated_by INTEGER REFERENCES users(id)
);

-- Índices
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_status ON users(status);
```

### 2. students (Estudiantes/Solicitudes)
```sql
CREATE TABLE students (
    id SERIAL PRIMARY KEY,
    document_type VARCHAR(10) NOT NULL CHECK (document_type IN ('DNI', 'CE')),
    document_number VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name_paterno VARCHAR(100) NOT NULL,
    last_name_materno VARCHAR(100),
    date_of_birth DATE,
    guardian_number VARCHAR(20),
    phone_number VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    email_provider VARCHAR(50),
    department VARCHAR(100),
    province VARCHAR(100),
    district VARCHAR(100),
    school VARCHAR(200),
    grade_year VARCHAR(10) CHECK (grade_year IN ('4to', '5to')),
    career_interest VARCHAR(100) NOT NULL,
    interest_level INTEGER NOT NULL CHECK (interest_level BETWEEN 1 AND 5),
    contact_method VARCHAR(20)[] CHECK (contact_method <@ ARRAY['Llamada', 'WhatsApp']),
    preferred_schedule VARCHAR(100)[],
    status VARCHAR(30) DEFAULT 'pending' CHECK (status IN (
        'pending', 'received', 'in_review', 'qualified',
        'contacted', 'scheduled', 'enrolled', 'rejected', 'paused'
    )),
    priority VARCHAR(20) DEFAULT 'medium' CHECK (priority IN ('high', 'medium', 'low')),
    assigned_to INTEGER REFERENCES users(id),
    tracking_code VARCHAR(50) UNIQUE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INTEGER REFERENCES users(id),
    updated_by INTEGER REFERENCES users(id)
);

-- Índices
CREATE INDEX idx_students_document ON students(document_number);
CREATE INDEX idx_students_status ON students(status);
CREATE INDEX idx_students_career ON students(career_interest);
CREATE INDEX idx_students_assigned ON students(assigned_to);
CREATE INDEX idx_students_tracking ON students(tracking_code);
CREATE INDEX idx_students_priority ON students(priority);
CREATE INDEX idx_students_interest ON students(interest_level);
```

### 3. student_status_history (Historial de estados)
```sql
CREATE TABLE student_status_history (
    id SERIAL PRIMARY KEY,
    student_id INTEGER NOT NULL REFERENCES students(id) ON DELETE CASCADE,
    from_status VARCHAR(30),
    to_status VARCHAR(30) NOT NULL,
    changed_by INTEGER NOT NULL REFERENCES users(id),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT
);

-- Índices
CREATE INDEX idx_status_history_student ON student_status_history(student_id);
CREATE INDEX idx_status_history_date ON student_status_history(changed_at);
```

### 4. communications (Comunicaciones)
```sql
CREATE TABLE communications (
    id SERIAL PRIMARY KEY,
    student_id INTEGER NOT NULL REFERENCES students(id) ON DELETE CASCADE,
    communication_type VARCHAR(20) NOT NULL CHECK (communication_type IN (
        'call', 'whatsapp', 'email', 'sms'
    )),
    direction VARCHAR(20) NOT NULL CHECK (direction IN ('outbound', 'inbound')),
    status VARCHAR(20) NOT NULL CHECK (status IN (
        'completed', 'failed', 'pending', 'no_answer'
    )),
    phone_number VARCHAR(20),
    email_address VARCHAR(100),
    message_content TEXT,
    call_duration INTEGER, -- en segundos
    recording_url VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INTEGER REFERENCES users(id)
);

-- Índices
CREATE INDEX idx_communications_student ON communications(student_id);
CREATE INDEX idx_communications_type ON communications(communication_type);
CREATE INDEX idx_communications_date ON communications(created_at);
```

### 5. appointments (Citas)
```sql
CREATE TABLE appointments (
    id SERIAL PRIMARY KEY,
    student_id INTEGER NOT NULL REFERENCES students(id) ON DELETE CASCADE,
    advisor_id INTEGER REFERENCES users(id),
    appointment_date TIMESTAMP NOT NULL,
    duration INTEGER DEFAULT 30, -- en minutos
    status VARCHAR(20) DEFAULT 'scheduled' CHECK (status IN (
        'scheduled', 'completed', 'cancelled', 'rescheduled', 'no_show'
    )),
    location VARCHAR(200),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INTEGER REFERENCES users(id),
    updated_by INTEGER REFERENCES users(id)
);

-- Índices
CREATE INDEX idx_appointments_student ON appointments(student_id);
CREATE INDEX idx_appointments_advisor ON appointments(advisor_id);
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_appointments_status ON appointments(status);
```

### 6. documents (Documentos)
```sql
CREATE TABLE documents (
    id SERIAL PRIMARY KEY,
    student_id INTEGER NOT NULL REFERENCES students(id) ON DELETE CASCADE,
    document_type VARCHAR(50) NOT NULL CHECK (document_type IN (
        'dni', 'certificate', 'photo', 'other'
    )),
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INTEGER,
    mime_type VARCHAR(100),
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    uploaded_by INTEGER REFERENCES users(id),
    is_verified BOOLEAN DEFAULT FALSE,
    notes TEXT
);

-- Índices
CREATE INDEX idx_documents_student ON documents(student_id);
CREATE INDEX idx_documents_type ON documents(document_type);
```

### 7. careers (Carreras)
```sql
CREATE TABLE careers (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    category VARCHAR(50),
    description TEXT,
    duration VARCHAR(50),
    requirements TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Índices
CREATE INDEX idx_careers_category ON careers(category);
CREATE INDEX idx_careers_active ON careers(is_active);
```

### 8. locations (Ubicaciones)
```sql
CREATE TABLE locations (
    id SERIAL PRIMARY KEY,
    department VARCHAR(100) NOT NULL,
    province VARCHAR(100) NOT NULL,
    district VARCHAR(100) NOT NULL,
    UNIQUE(department, province, district)
);

-- Índices
CREATE INDEX idx_locations_department ON locations(department);
CREATE INDEX idx_locations_province ON locations(province);
```

### 9. alerts (Alertas)
```sql
CREATE TABLE alerts (
    id SERIAL PRIMARY KEY,
    alert_type VARCHAR(30) NOT NULL CHECK (alert_type IN (
        'critical', 'important', 'informational'
    )),
    title VARCHAR(200) NOT NULL,
    description TEXT,
    module VARCHAR(50),
    action_url VARCHAR(255),
    is_dismissible BOOLEAN DEFAULT TRUE,
    is_resolved BOOLEAN DEFAULT FALSE,
    resolved_at TIMESTAMP,
    resolved_by INTEGER REFERENCES users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP
);

-- Índices
CREATE INDEX idx_alerts_type ON alerts(alert_type);
CREATE INDEX idx_alerts_resolved ON alerts(is_resolved);
CREATE INDEX idx_alerts_created ON alerts(created_at);
```

### 10. user_alerts (Alertas por usuario)
```sql
CREATE TABLE user_alerts (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    alert_id INTEGER NOT NULL REFERENCES alerts(id) ON DELETE CASCADE,
    is_read BOOLEAN DEFAULT FALSE,
    is_dismissed BOOLEAN DEFAULT FALSE,
    dismissed_at TIMESTAMP,
    read_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, alert_id)
);

-- Índices
CREATE INDEX idx_user_alerts_user ON user_alerts(user_id);
CREATE INDEX idx_user_alerts_read ON user_alerts(is_read);
```

### 11. audit_logs (Logs de auditoría)
```sql
CREATE TABLE audit_logs (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id),
    action VARCHAR(50) NOT NULL,
    module VARCHAR(50) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INTEGER,
    old_values JSONB,
    new_values JSONB,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Índices
CREATE INDEX idx_audit_logs_user ON audit_logs(user_id);
CREATE INDEX idx_audit_logs_action ON audit_logs(action);
CREATE INDEX idx_audit_logs_module ON audit_logs(module);
CREATE INDEX idx_audit_logs_date ON audit_logs(created_at);
```

### 12. system_config (Configuración del sistema)
```sql
CREATE TABLE system_config (
    id SERIAL PRIMARY KEY,
    config_key VARCHAR(100) UNIQUE NOT NULL,
    config_value TEXT,
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INTEGER REFERENCES users(id)
);

-- Índices
CREATE INDEX idx_config_key ON system_config(config_key);
```

### 13. schedules (Horarios de contacto)
```sql
CREATE TABLE schedules (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    days VARCHAR(20)[] CHECK (days <@ ARRAY['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo']),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Índices
CREATE INDEX idx_schedules_active ON schedules(is_active);
```

## Relaciones

```
users (1) ----< (N) students (assigned_to)
users (1) ----< (N) student_status_history (changed_by)
users (1) ----< (N) communications (created_by)
users (1) ----< (N) appointments (advisor_id)
users (1) ----< (N) documents (uploaded_by)
users (1) ----< (N) user_alerts (user_id)
users (1) ----< (N) audit_logs (user_id)
users (1) ----< (N) system_config (updated_by)

students (1) ----< (N) student_status_history
students (1) ----< (N) communications
students (1) ----< (N) appointments
students (1) ----< (N) documents

alerts (1) ----< (N) user_alerts
```

## Datos Iniciales (Seeds)

### Insertar carreras por defecto
```sql
INSERT INTO careers (name, category, description, duration) VALUES
('Mecánica Automotriz', 'Mecánica', 'Formación en mantenimiento y reparación de vehículos', '3 años'),
('Electricidad Industrial', 'Electricidad', 'Instalación y mantenimiento de sistemas eléctricos', '3 años'),
('Informática y Computación', 'Informática', 'Desarrollo de software y redes', '3 años'),
('Refrigeración y Climatización', 'Mecánica', 'Instalación de sistemas de refrigeración', '2 años'),
('Electrónica Industrial', 'Electricidad', 'Sistemas electrónicos y automatización', '3 años');
```

### Insertar horarios por defecto
```sql
INSERT INTO schedules (name, description, start_time, end_time, days) VALUES
('Mañana', 'Horario de mañana', '08:00:00', '14:00:00', ARRAY['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']),
('Tarde', 'Horario de tarde', '13:00:00', '18:00:00', ARRAY['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']),
('Noche', 'Horario de noche', '18:00:00', '20:00:00', ARRAY['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']);
```

### Insertar ubicaciones por defecto (Lima)
```sql
INSERT INTO locations (department, province, district) VALUES
('Lima', 'Lima', 'San Miguel'),
('Lima', 'Lima', 'Miraflores'),
('Lima', 'Lima', 'San Borja'),
('Lima', 'Lima', 'Surco'),
('Lima', 'Lima', 'La Molina');
```

## Consideraciones de Diseño

1. **Soft Deletes**: No implementados por defecto, se pueden agregar columnas `deleted_at` si es necesario
2. **Timestamps**: Todas las tablas principales tienen `created_at` y `updated_at`
3. **Referencias**: Claves foráneas con CASCADE DELETE donde es apropiado
4. **JSONB**: Uso de JSONB para datos flexibles (old_values, new_values en audit_logs)
5. **Arrays**: Uso de arrays PostgreSQL para contact_method, preferred_schedule, days
6. **Constraints**: CHECK constraints para asegurar integridad de datos
7. **Índices**: Índices en columnas frecuentemente consultadas

## Optimizaciones Sugeridas

1. **Partitioning**: Considerar particionar tablas grandes por fecha (communications, audit_logs)
2. **Materialized Views**: Para reportes complejos y agregaciones
3. **Full Text Search**: Implementar búsqueda de texto completo en students
4. **Connection Pooling**: Configurar pool de conexiones eficiente
5. **Caching**: Implementar caching de consultas frecuentes (careers, locations)
