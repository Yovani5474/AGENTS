<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <?php $roleLabels = ['super_admin' => 'Super Administrador', 'admin' => 'Administrador', 'advisor' => 'Asesor / Operador', 'auditor' => 'Auditor (solo lectura)']; ?>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SENATI DIGITAL</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="/wp-admin/dashboard" class="nav-item">Dashboard</a>
                <a href="/wp-admin/students" class="nav-item">Estudiantes</a>
                <a href="/wp-admin/users" class="nav-item active">Usuarios</a>
                <a href="#" class="nav-item">Reportes</a>
            </nav>
            <div class="sidebar-footer">
                <p>Usuario: <?php echo e(session('user_name')); ?></p>
                <a href="/wp-admin/logout" class="btn btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1>Editar Usuario</h1>
                <div class="header-actions">
                    <a href="/wp-admin/users" class="btn btn-secondary">← Volver</a>
                </div>
            </header>

            <?php if (session('error')): ?>
                <div class="alert alert-error" style="margin: 20px 35px 0;">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <div class="form-container-admin">
                <form method="POST" action="/wp-admin/users/<?php echo $user['id']; ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-section-admin">
                        <h2>Datos del Usuario</h2>
                        <div class="form-group">
                            <label for="username">Usuario *</label>
                            <input type="text" id="username" name="username" value="<?php echo e($user['username']); ?>" required maxlength="50">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo e($user['email']); ?>" required maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="full_name">Nombre completo *</label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo e($user['full_name']); ?>" required maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="password">Nueva contraseña (dejar vacío para no cambiar)</label>
                            <input type="password" id="password" name="password" minlength="8">
                        </div>
                        <div class="form-group">
                            <label for="role">Rol *</label>
                            <select id="role" name="role" required>
                                <?php foreach ($roleLabels as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo $user['role'] === $value ? 'selected' : ''; ?>>
                                        <?php echo e($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Estado *</label>
                            <select id="status" name="status" required>
                                <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Activo</option>
                                <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactivo</option>
                                <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspendido</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
