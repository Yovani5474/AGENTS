<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes - SENATI Digital</title>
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
                <h1>GESTIÓN DE ESTUDIANTES</h1>
                <div class="header-actions">
                    <a href="/wp-admin/students/create" class="btn btn-primary">Nuevo Estudiante</a>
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

            <!-- Filtros -->
            <div class="filters-card">
                <form method="GET" action="/wp-admin/students" class="filters-form">
                    <div class="filters-grid">
                        <div class="form-group">
                            <label for="q">Buscar</label>
                            <input type="text" id="q" name="q" value="<?php echo e(input('q', '')); ?>" placeholder="Nombre, DNI, celular, email">
                        </div>
                        <div class="form-group">
                            <label for="status">Estado</label>
                            <select id="status" name="status">
                                <option value="">Todos</option>
                                <?php foreach (student_statuses() as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo input('status') === $value ? 'selected' : ''; ?>>
                                        <?php echo e($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="career">Carrera</label>
                            <select id="career" name="career">
                                <option value="">Todas</option>
                                <?php foreach ($careers as $c): ?>
                                    <option value="<?php echo e($c['career_interest']); ?>" <?php echo input('career') === $c['career_interest'] ? 'selected' : ''; ?>>
                                        <?php echo e($c['career_interest']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="interest_level">Interés</label>
                            <select id="interest_level" name="interest_level">
                                <option value="">Todos</option>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?php echo $i; ?>" <?php echo input('interest_level') !== null && input('interest_level') !== '' && (int)input('interest_level') === $i ? 'selected' : ''; ?>>
                                        <?php echo $i; ?> ★
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date_from">Desde</label>
                            <input type="date" id="date_from" name="date_from" value="<?php echo e(input('date_from', '')); ?>">
                        </div>
                        <div class="form-group">
                            <label for="date_to">Hasta</label>
                            <input type="date" id="date_to" name="date_to" value="<?php echo e(input('date_to', '')); ?>">
                        </div>
                    </div>
                    <div class="filters-actions">
                        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
                        <a href="/wp-admin/students" class="btn btn-secondary btn-sm">Limpiar</a>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <?php if (empty($students)): ?>
                    <div class="table-wrapper">
                        <div class="empty-state">
                            <div class="empty-icon">🔍</div>
                            <p>No hay estudiantes que coincidan con los filtros</p>
                        </div>
                    </div>
                <?php else: ?>
                    <p style="padding: 0 0 10px; color: var(--gray-600); font-size: 13px;">
                        <?php echo count($students); ?> resultado(s)
                    </p>
                    <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Nombre</th>
                                <th>Celular</th>
                                <th>Carrera</th>
                                <th>Estado</th>
                                <th>Interés</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <?php
                                $phoneDigits = preg_replace('/\D/', '', $student['phone_number']);
                                $waMessage = rawurlencode(
                                    'Hola ' . trim($student['first_name']) . ', te contactamos de SENATI sobre tu solicitud de la carrera de ' . $student['career_interest'] . '. ¿Tienes un momento para conversar?'
                                );
                                ?>
                                <tr>
                                    <td><?php echo e($student['document_number']); ?></td>
                                    <td>
                                        <strong><?php echo e(trim($student['first_name'] . ' ' . $student['last_name_paterno'])); ?></strong>
                                        <?php if (!empty($student['last_name_materno'])): ?>
                                            <br><small style="color: var(--gray-600);"><?php echo e($student['last_name_materno']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($student['phone_number']); ?></td>
                                    <td><?php echo e($student['career_interest']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo e($student['status']); ?>">
                                            <?php echo e(status_label($student['status'])); ?>
                                        </span>
                                    </td>
                                    <td><span class="stars"><?php echo str_repeat('★', (int)$student['interest_level']); ?></span></td>
                                    <td><?php echo format_date($student['created_at']); ?></td>
                                    <td>
                                        <div class="btn-group" style="gap: 6px;">
                                            <a href="/wp-admin/students/<?php echo $student['id']; ?>" class="btn btn-sm btn-primary" title="Ver detalle">Ver</a>
                                            <a href="tel:<?php echo e($phoneDigits); ?>" class="btn btn-sm btn-success" title="Llamar">📞</a>
                                            <a href="https://wa.me/<?php echo e($phoneDigits); ?>?text=<?php echo $waMessage; ?>" target="_blank" rel="noopener" class="btn btn-sm btn-whatsapp" title="WhatsApp">💬</a>
                                            <?php if (in_array($student['status'], ['pending', 'received', 'in_review', 'qualified'], true)): ?>
                                                <form method="POST" action="/wp-admin/students/<?php echo $student['id']; ?>/status" style="display:inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="status" value="contacted">
                                                    <input type="hidden" name="redirect_to" value="/wp-admin/students<?php echo isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''; ?>">
                                                    <button type="submit" class="btn btn-sm btn-secondary" title="Marcar como contactado">✓ Contactado</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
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
