<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Estudiante - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SENATI DIGITAL</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="/wp-admin/dashboard" class="nav-item">Dashboard</a>
                <a href="/wp-admin/students" class="nav-item active">Estudiantes</a>
                <a href="/wp-admin/users" class="nav-item">Usuarios</a>
                <a href="#" class="nav-item">Reportes</a>
            </nav>
            <div class="sidebar-footer">
                <p>Usuario: <?php echo e(session('user_name')); ?></p>
                <a href="/wp-admin/logout" class="btn btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <h1>Gestión de Estudiantes</h1>
                <div class="header-actions">
                    <a href="/wp-admin/students" class="btn btn-secondary">← Volver</a>
                </div>
            </header>

            <?php if (session('success')): ?>
                <div class="alert alert-success" style="margin: 20px 35px 0;">
                    <?php echo e(session('success')); ?>
                    <?php session_forget('success'); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="alert alert-error" style="margin: 20px 35px 0;">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <?php
            $fullName = trim($student['first_name'] . ' ' . $student['last_name_paterno'] . ' ' . ($student['last_name_materno'] ?? ''));
            $contactMethods = json_decode($student['contact_method'] ?? '', true);
            $contactLabel = is_array($contactMethods) ? implode(', ', $contactMethods) : ($student['contact_method'] ?: 'No especificado');
            ?>

            <!-- Hero del estudiante -->
            <div class="detail-hero">
                <div>
                    <h1><?php echo e($fullName); ?></h1>
                    <div class="detail-sub">
                        <span>DNI: <?php echo e($student['document_number']); ?></span>
                        <span><?php echo e($student['career_interest']); ?></span>
                        <span class="stars"><?php echo str_repeat('★', (int)$student['interest_level']); ?></span>
                    </div>
                </div>
                <div>
                    <span class="badge badge-<?php echo e($student['status']); ?>" style="font-size: 13px; padding: 8px 18px;">
                        <?php echo e(status_label($student['status'])); ?>
                    </span>
                </div>
            </div>

            <div class="detail-grid">
                <!-- Información personal -->
                <div class="info-card">
                    <h2>👤 Información Personal</h2>
                    <ul class="info-list">
                        <li><span class="info-label">DNI</span><span class="info-value"><?php echo e($student['document_number']); ?></span></li>
                        <li><span class="info-label">Nombre completo</span><span class="info-value"><?php echo e($fullName); ?></span></li>
                        <li><span class="info-label">Celular</span><span class="info-value"><?php echo e($student['phone_number']); ?></span></li>
                        <li><span class="info-label">Email</span><span class="info-value"><?php echo e($student['email'] ?: 'No especificado'); ?></span></li>
                        <?php if (!empty($student['guardian_full_name'])): ?>
                            <li><span class="info-label">Apoderado</span><span class="info-value"><?php echo e($student['guardian_full_name']); ?></span></li>
                            <li><span class="info-label">Parentesco</span><span class="info-value"><?php echo e($student['guardian_relationship'] ?: '-'); ?></span></li>
                            <li><span class="info-label">Tel. apoderado</span><span class="info-value"><?php echo e($student['guardian_phone'] ?: '-'); ?></span></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Ubicación y académico -->
                <div class="info-card">
                    <h2>🎓 Información Académica</h2>
                    <ul class="info-list">
                        <li><span class="info-label">Departamento</span><span class="info-value"><?php echo e($student['department'] ?: '-'); ?></span></li>
                        <li><span class="info-label">Provincia</span><span class="info-value"><?php echo e($student['province'] ?: '-'); ?></span></li>
                        <li><span class="info-label">Distrito</span><span class="info-value"><?php echo e($student['district'] ?: '-'); ?></span></li>
                        <li><span class="info-label">Colegio</span><span class="info-value"><?php echo e($student['school'] ?: 'No especificado'); ?></span></li>
                        <li><span class="info-label">Año/Grado</span><span class="info-value"><?php echo e($student['grade_year'] ?: 'No especificado'); ?></span></li>
                        <li><span class="info-label">Carrera de interés</span><span class="info-value"><?php echo e($student['career_interest']); ?></span></li>
                        <li><span class="info-label">Nivel de interés</span><span class="info-value stars"><?php echo str_repeat('★', (int)$student['interest_level']); ?> (<?php echo (int)$student['interest_level']; ?>/5)</span></li>
                        <li><span class="info-label">Medio de contacto</span><span class="info-value"><?php echo e($contactLabel); ?></span></li>
                        <li><span class="info-label">Horario preferido</span><span class="info-value"><?php echo e($student['preferred_schedule'] ?: 'No especificado'); ?></span></li>
                    </ul>
                </div>

                <!-- Acciones de contacto -->
                <div class="info-card">
                    <h2>📞 Contacto</h2>
                    <div class="btn-group" style="margin-bottom: 18px;">
                        <a href="tel:<?php echo e(preg_replace('/\D/', '', $student['phone_number'])); ?>" class="btn btn-success btn-sm">📞 Llamar</a>
                        <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $student['phone_number'])); ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">💬 WhatsApp</a>
                        <?php if ($student['email']): ?>
                            <a href="mailto:<?php echo e($student['email']); ?>" class="btn btn-primary btn-sm">📧 Email</a>
                        <?php endif; ?>
                    </div>

                    <?php if (has_role('super_admin', 'admin', 'advisor')): ?>
                    <h2 style="margin-top: 8px;">Registrar comunicación</h2>
                    <form method="POST" action="/wp-admin/students/<?php echo $student['id']; ?>/communications">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="communication_type">Tipo</label>
                            <select id="communication_type" name="communication_type" required>
                                <option value="call">Llamada</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="email">Email</option>
                                <option value="sms">SMS</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="direction">Dirección</label>
                            <select id="direction" name="direction">
                                <option value="outbound">Saliente (nosotros contactamos)</option>
                                <option value="inbound">Entrante (el estudiante contactó)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comm_status">Resultado</label>
                            <select id="comm_status" name="status">
                                <option value="completed">Completada</option>
                                <option value="no_answer">Sin respuesta</option>
                                <option value="failed">Fallida</option>
                                <option value="pending">Pendiente</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comm_notes">Notas</label>
                            <textarea id="comm_notes" name="notes" rows="2" placeholder="Detalle de la comunicación..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Registrar</button>
                    </form>
                    <?php endif; ?>
                </div>

                <!-- Gestión (estado + cita) -->
                <div class="info-card">
                    <h2>⚙️ Gestión</h2>

                    <?php if (has_role('super_admin', 'admin', 'advisor')): ?>
                    <h2 style="font-size: 14px; margin-bottom: 12px;">Cambiar estado</h2>
                    <form method="POST" action="/wp-admin/students/<?php echo $student['id']; ?>/status">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="status">Nuevo estado</label>
                            <select id="status" name="status" required>
                                <?php foreach (student_statuses() as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo $value === $student['status'] ? 'disabled' : ''; ?>>
                                        <?php echo e($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status_notes">Notas (opcional)</label>
                            <textarea id="status_notes" name="notes" rows="2" placeholder="Motivo del cambio, observaciones..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Actualizar Estado</button>
                    </form>

                    <h2 style="font-size: 14px; margin: 20px 0 12px;">Agendar cita</h2>
                    <form method="POST" action="/wp-admin/students/<?php echo $student['id']; ?>/appointments">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="appointment_date">Fecha y hora *</label>
                            <input type="datetime-local" id="appointment_date" name="appointment_date" required>
                        </div>
                        <div class="form-group">
                            <label for="duration">Duración (minutos)</label>
                            <input type="number" id="duration" name="duration" value="30" min="15" max="240">
                        </div>
                        <div class="form-group">
                            <label for="location">Lugar / Modalidad</label>
                            <input type="text" id="location" name="location" placeholder="Ej: Oficina SENATI, Videollamada">
                        </div>
                        <div class="form-group">
                            <label for="appt_notes">Notas</label>
                            <textarea id="appt_notes" name="notes" rows="2" placeholder="Observaciones de la cita..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Agendar Cita</button>
                    </form>
                    <?php endif; ?>

                    <h2 style="font-size: 14px; margin: 20px 0 12px;">Registro</h2>
                    <ul class="info-list">
                        <li><span class="info-label">Código de seguimiento</span><span class="info-value"><?php echo e($student['tracking_code'] ?: '-'); ?></span></li>
                        <li><span class="info-label">Estado actual</span><span class="info-value"><span class="badge badge-<?php echo e($student['status']); ?>"><?php echo e(status_label($student['status'])); ?></span></span></li>
                        <li><span class="info-label">Prioridad</span><span class="info-value"><?php echo e(ucfirst($student['priority'] ?? 'medium')); ?></span></li>
                        <li><span class="info-label">Fecha de registro</span><span class="info-value"><?php echo format_date($student['created_at'], 'd/m/Y H:i'); ?></span></li>
                    </ul>
                </div>

                <!-- Historial de estados (timeline) -->
                <div class="info-card detail-full">
                    <h2>� Historial de Estados</h2>
                    <?php if (empty($statusHistory)): ?>
                        <div class="empty-state"><div class="empty-icon">📋</div><p>No hay historial de cambios de estado</p></div>
                    <?php else: ?>
                        <ul class="timeline">
                            <?php foreach ($statusHistory as $history): ?>
                                <li>
                                    <span class="timeline-status"><?php echo $history['from_status'] ? e(status_label($history['from_status'])) . ' → ' : ''; ?><?php echo e(status_label($history['to_status'])); ?></span>
                                    <span class="timeline-date"> · <?php echo format_date($history['changed_at'], 'd/m/Y H:i'); ?></span>
                                    <?php if ($history['notes']): ?>
                                        <div style="color: var(--gray-600); font-size: 13px; margin-top: 2px;"><?php echo e($history['notes']); ?></div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Citas -->
                <div class="info-card">
                    <h2>�️ Citas</h2>
                    <?php if (empty($appointments)): ?>
                        <div class="empty-state"><div class="empty-icon">📅</div><p>No hay citas agendadas</p></div>
                    <?php else: ?>
                        <ul class="info-list">
                            <?php foreach ($appointments as $appt): ?>
                                <li>
                                    <span class="info-label"><?php echo format_date($appt['appointment_date'], 'd/m/Y H:i'); ?></span>
                                    <span class="info-value"><?php echo e($appt['location'] ?: ''); ?> · <?php echo e($appt['status']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Comunicaciones -->
                <div class="info-card">
                    <h2>📊 Comunicaciones</h2>
                    <?php if (empty($communications)): ?>
                        <div class="empty-state"><div class="empty-icon">📞</div><p>No hay comunicaciones registradas</p></div>
                    <?php else: ?>
                        <ul class="info-list">
                            <?php foreach ($communications as $comm): ?>
                                <li>
                                    <span class="info-label comm-type"><?php echo e($comm['communication_type']); ?> · <?php echo e($comm['direction']); ?></span>
                                    <span class="info-value"><?php echo e($comm['status']); ?> · <?php echo format_date($comm['created_at'], 'd/m H:i'); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
