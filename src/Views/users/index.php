<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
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
                <h1>GESTIÓN DE USUARIOS</h1>
                <div class="header-actions">
                    <?php if (has_role('super_admin')): ?>
                        <a href="/wp-admin/users/create" class="btn btn-primary">Nuevo Usuario</a>
                    <?php endif; ?>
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

            <div class="table-container">
                <?php if (empty($users)): ?>
                    <div class="table-wrapper">
                        <div class="empty-state">
                            <div class="empty-icon">👥</div>
                            <p>No hay usuarios registrados</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Último acceso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo e($u['username']); ?></td>
                                    <td><?php echo e($u['full_name']); ?></td>
                                    <td><?php echo e($u['email']); ?></td>
                                    <td><?php echo e($u['role']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $u['status'] === 'active' ? 'enrolled' : 'rejected'; ?>">
                                            <?php echo e($u['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $u['last_login'] ? format_date($u['last_login'], 'd/m/Y H:i') : 'Nunca'; ?></td>
                                    <td>
                                        <?php if (has_role('super_admin')): ?>
                                            <a href="/wp-admin/users/<?php echo $u['id']; ?>/edit" class="btn btn-sm btn-primary">Editar</a>
                                            <?php if ((int)$u['id'] !== (int)session('user_id')): ?>
                                                <form method="POST" action="/wp-admin/users/<?php echo $u['id']; ?>/toggle" style="display:inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-sm <?php echo $u['status'] === 'active' ? 'btn-danger' : 'btn-secondary'; ?>">
                                                        <?php echo $u['status'] === 'active' ? 'Desactivar' : 'Activar'; ?>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
