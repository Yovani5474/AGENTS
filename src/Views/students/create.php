<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Estudiante - SENATI Digital</title>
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
                <h1>Nuevo Estudiante</h1>
                <div class="header-actions">
                    <a href="/wp-admin/students" class="btn btn-secondary">Volver</a>
                </div>
            </header>

            <?php if (session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <div class="form-container-admin">
                <form method="POST" action="/wp-admin/students">
                    <?php echo csrf_field(); ?>

                    <!-- Datos Personales -->
                    <div class="form-section-admin">
                        <h2>Datos Personales</h2>
                        <div class="form-group">
                            <label for="document_number">DNI *</label>
                            <input type="text" id="document_number" name="document_number" required maxlength="8" pattern="[0-9]{8}" placeholder="Ingrese 8 dígitos">
                        </div>
                        <div class="form-group">
                            <label for="first_name">Nombre *</label>
                            <input type="text" id="first_name" name="first_name" required placeholder="Ej: Juan Carlos">
                        </div>
                        <div class="form-group">
                            <label for="last_name_paterno">Apellido Paterno *</label>
                            <input type="text" id="last_name_paterno" name="last_name_paterno" required placeholder="Ej: Pérez">
                        </div>
                        <div class="form-group">
                            <label for="last_name_materno">Apellido Materno</label>
                            <input type="text" id="last_name_materno" name="last_name_materno" placeholder="Ej: García">
                        </div>
                    </div>

                    <!-- Contacto -->
                    <div class="form-section-admin">
                        <h2>Contacto</h2>
                        <div class="form-group">
                            <label for="phone_number">Celular *</label>
                            <input type="tel" id="phone_number" name="phone_number" required pattern="[0-9]{9}" placeholder="Ingrese 9 dígitos">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="usuario@gmail.com">
                        </div>
                        <div class="form-group">
                            <label for="email_provider">Proveedor de Email</label>
                            <select id="email_provider" name="email_provider">
                                <option value="">Seleccionar...</option>
                                <option value="gmail.com">gmail.com</option>
                                <option value="hotmail.com">hotmail.com</option>
                                <option value="yahoo.com">yahoo.com</option>
                                <option value="outlook.com">outlook.com</option>
                            </select>
                        </div>
                    </div>

                    <!-- Ubicación -->
                    <div class="form-section-admin">
                        <h2>Ubicación</h2>
                        <div class="form-group">
                            <label for="department">Departamento</label>
                            <input type="text" id="department" name="department" placeholder="Ej: Lima">
                        </div>
                        <div class="form-group">
                            <label for="province">Provincia</label>
                            <input type="text" id="province" name="province" placeholder="Ej: Lima">
                        </div>
                        <div class="form-group">
                            <label for="district">Distrito</label>
                            <input type="text" id="district" name="district" placeholder="Ej: San Miguel">
                        </div>
                    </div>

                    <!-- Información Académica -->
                    <div class="form-section-admin">
                        <h2>Información Académica</h2>
                        <div class="form-group">
                            <label for="school">Colegio</label>
                            <input type="text" id="school" name="school" placeholder="Ej: Colegio Nacional">
                        </div>
                        <div class="form-group">
                            <label for="grade_year">Año/Grado</label>
                            <select id="grade_year" name="grade_year">
                                <option value="">Seleccionar...</option>
                                <option value="4to">4to</option>
                                <option value="5to">5to</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="career_interest">Carrera de Interés *</label>
                            <select id="career_interest" name="career_interest" required>
                                <option value="">Seleccionar...</option>
                                <?php foreach ($careers as $career): ?>
                                    <option value="<?php echo e($career['name']); ?>">
                                        <?php echo e($career['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Preferencias -->
                    <div class="form-section-admin">
                        <h2>Preferencias</h2>
                        <div class="form-group">
                            <label>Medio de Contacto (máximo 2)</label>
                            <div class="checkbox-group">
                                <label>
                                    <input type="checkbox" name="contact_method[]" value="Llamada"> Llamada
                                </label>
                                <label>
                                    <input type="checkbox" name="contact_method[]" value="WhatsApp"> WhatsApp
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Horario</label>
                            <div class="checkbox-group">
                                <label>
                                    <input type="checkbox" name="preferred_schedule[]" value="08:00-14:00"> 08:00 a.m. - 2:00 p.m.
                                </label>
                                <label>
                                    <input type="checkbox" name="preferred_schedule[]" value="13:00-18:00"> 01:00 p.m. - 6:00 p.m.
                                </label>
                                <label>
                                    <input type="checkbox" name="preferred_schedule[]" value="18:00-20:00"> 06:00 p.m. - 8:00 p.m.
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Interés en SENATI * (1=Muy bajo, 5=Muy alto)</label>
                            <div class="calificacion-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <input type="radio" id="interest_<?php echo $i; ?>" name="interest_level" value="<?php echo $i; ?>" required>
                                    <label for="interest_<?php echo $i; ?>">★</label>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Guardar Estudiante</button>
                        <a href="/wp-admin/students" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
