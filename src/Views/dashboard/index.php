<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <?php
    $maxCareer = !empty($byCareer) ? max(array_column($byCareer, 'c')) : 1;
    $maxDept = !empty($byDepartment) ? max(array_column($byDepartment, 'c')) : 1;
    $maxTrend = !empty($trend) ? max(array_column($trend, 'c')) : 1;
    ?>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SENATI DIGITAL</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="/wp-admin/dashboard" class="nav-item active">Dashboard</a>
                <a href="/wp-admin/students" class="nav-item">Estudiantes</a>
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
                <h1>PANEL DE CONTROL</h1>
                <div class="header-actions">
                    <span class="notification-badge"><?php echo count($alerts); ?> alerta(s)</span>
                </div>
            </header>

            <?php if (session('error')): ?>
                <div class="alert alert-danger" style="margin: 20px 35px 0;">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>
            <?php if (session('success')): ?>
                <div class="alert alert-success" style="margin: 20px 35px 0;">
                    <?php echo e(session('success')); ?>
                    <?php session_forget('success'); ?>
                </div>
            <?php endif; ?>

            <?php
            $criticalAlerts = array_filter($alerts, fn($a) => $a['alert_type'] === 'critical');
            if (!empty($criticalAlerts)):
            ?>
                <div class="alert alert-critical" style="margin: 20px 35px 0;">
                    <strong>Alertas críticas:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        <?php foreach ($criticalAlerts as $ca): ?>
                            <li><?php echo e($ca['title']); ?> — <?php echo e($ca['description']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- KPI Cards -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <h3><?php echo $stats['total_students']; ?></h3>
                    <p>Solicitudes</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['pending_attention']; ?></h3>
                    <p>Pendientes de Atención</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['enrolled']; ?></h3>
                    <p>Matriculados</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['conversion_rate']; ?>%</h3>
                    <p>Conversión</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['calls_today']; ?></h3>
                    <p>Llamadas Hoy</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['contacted_week']; ?></h3>
                    <p>Contactados (7 días)</p>
                </div>
                <div class="kpi-card">
                    <h3><?php echo $stats['appointments_today']; ?></h3>
                    <p>Citas Hoy</p>
                </div>
            </div>

            <!-- Charts row -->
            <div class="dashboard-charts">
                <div class="chart-card">
                    <h2>Solicitudes por Estado</h2>
                    <table>
                        <tbody>
                            <?php foreach ($byStatus as $row): ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-<?php echo e($row['status']); ?>">
                                            <?php echo e(status_label($row['status'])); ?>
                                        </span>
                                    </td>
                                    <td style="text-align:right; font-weight:600;"><?php echo (int)$row['c']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($byStatus)): ?>
                                <tr><td>Sin datos</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="chart-card">
                    <h2>Carreras de Interés</h2>
                    <?php if (empty($byCareer)): ?>
                        <p>Sin datos</p>
                    <?php else: ?>
                        <?php foreach ($byCareer as $row): ?>
                            <div class="bar-row">
                                <span class="bar-label"><?php echo e($row['career_interest']); ?></span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width: <?php echo round($row['c'] / $maxCareer * 100); ?>%;"></div>
                                </div>
                                <span class="bar-value"><?php echo (int)$row['c']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="chart-card">
                    <h2>Departamentos</h2>
                    <?php if (empty($byDepartment)): ?>
                        <p>Sin datos</p>
                    <?php else: ?>
                        <?php foreach ($byDepartment as $row): ?>
                            <div class="bar-row">
                                <span class="bar-label"><?php echo e($row['department']); ?></span>
                                <div class="bar-track">
                                    <div class="bar-fill bar-fill-alt" style="width: <?php echo round($row['c'] / $maxDept * 100); ?>%;"></div>
                                </div>
                                <span class="bar-value"><?php echo (int)$row['c']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Trend -->
            <div class="alerts-section">
                <h2>Registros por Día (últimos 30 días)</h2>
                <?php if (empty($trend)): ?>
                    <p>Sin datos</p>
                <?php else: ?>
                    <div class="trend-chart">
                        <?php foreach ($trend as $row): ?>
                            <div class="trend-bar" title="<?php echo e($row['day']); ?>: <?php echo (int)$row['c']; ?>">
                                <div class="trend-fill" style="height: <?php echo max(4, round($row['c'] / $maxTrend * 100)); ?>%;"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Alerts -->
            <div class="alerts-section">
                <h2>Alertas</h2>
                <?php if (empty($alerts)): ?>
                    <p>No hay alertas pendientes</p>
                <?php else: ?>
                    <?php foreach ($alerts as $alert): ?>
                        <div class="alert alert-<?php echo e($alert['alert_type']); ?> alert-dismissible">
                            <div>
                                <strong><?php echo e($alert['title']); ?></strong>
                                <p><?php echo e($alert['description']); ?></p>
                                <?php if ($alert['action_url']): ?>
                                    <a href="<?php echo e($alert['action_url']); ?>" class="btn btn-sm btn-secondary">Ver</a>
                                <?php endif; ?>
                            </div>
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <?php if ($alert['alert_type'] === 'important'): ?>
                                    <form method="POST" action="/wp-admin/alerts/<?php echo $alert['id']; ?>/dismiss"
                                          onsubmit="return confirm('Esta alerta reaparecerá en 1 hora si el problema persiste. ¿Cerrar?');">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-secondary">Cerrar (1 h)</button>
                                    </form>
                                    <form method="POST" action="/wp-admin/alerts/<?php echo $alert['id']; ?>/resolve">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Resolver</button>
                                    </form>
                                <?php elseif ($alert['alert_type'] === 'informational'): ?>
                                    <form method="POST" action="/wp-admin/alerts/<?php echo $alert['id']; ?>/dismiss">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-secondary">Descartar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
