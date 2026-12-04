<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de tu Solicitud - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        .track-steps {
            display: flex;
            justify-content: space-between;
            margin: 25px 0 10px;
            position: relative;
        }
        .track-steps::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 24px;
            right: 24px;
            height: 3px;
            background: var(--gray-200);
            z-index: 1;
        }
        .track-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            position: relative;
            z-index: 2;
            flex: 1;
        }
        .track-dot {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--gray-200);
            color: var(--gray-600);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .track-step.done .track-dot {
            background: var(--success);
            color: white;
        }
        .track-step.current .track-dot {
            background: var(--senati-blue);
            color: white;
            box-shadow: 0 0 0 5px rgba(0,102,204,0.18);
            transform: scale(1.1);
        }
        .track-label {
            font-size: 11px;
            color: var(--gray-600);
            text-align: center;
            font-weight: 500;
        }
        .track-step.current .track-label {
            color: var(--senati-blue);
            font-weight: 700;
        }
        .track-step.done .track-label {
            color: var(--success);
        }
        .track-status-hero {
            text-align: center;
            padding: 10px 0 5px;
        }
    </style>
</head>
<body class="public-page">
    <?php
    $funnel = ['pending', 'received', 'in_review', 'qualified', 'contacted', 'scheduled', 'enrolled'];
    $currentIndex = array_search($student['status'], $funnel, true);
    $isRejected = $student['status'] === 'rejected';
    $isPaused = $student['status'] === 'paused';
    $fullName = trim($student['first_name'] . ' ' . $student['last_name_paterno']);
    $stepLabels = [
        'pending' => 'Solicitud',
        'received' => 'Recibida',
        'in_review' => 'En revisión',
        'qualified' => 'Calificada',
        'contacted' => 'Contactado',
        'scheduled' => 'Cita agendada',
        'enrolled' => 'Matriculado',
    ];
    ?>
    <div class="public-container" style="max-width: 640px;">
        <div class="public-header">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Estado de tu solicitud</p>
            </div>
        </div>

        <div class="form-container">
            <div class="track-status-hero">
                <h2 style="color: var(--senati-blue); margin-bottom: 4px;"><?php echo e($fullName); ?></h2>
                <p style="color: var(--gray-600); font-size: 14px;">
                    Solicitud <strong><?php echo e($student['tracking_code'] ?: ('#' . $student['id'])); ?></strong> ·
                    Carrera: <?php echo e($student['career_interest']); ?> ·
                    Registrada el <?php echo format_date($student['created_at']); ?>
                </p>
                <div style="margin-top: 14px;">
                    <span class="badge badge-<?php echo e($student['status']); ?>" style="font-size: 13px; padding: 8px 18px;">
                        <?php echo e(status_label($student['status'])); ?>
                    </span>
                </div>
            </div>

            <?php if ($isRejected || $isPaused): ?>
                <div class="alert alert-warning" style="margin-top: 20px;">
                    <?php echo $isRejected
                        ? 'Tu solicitud no pudo continuar. Si crees que es un error, contáctanos.'
                        : 'Tu solicitud está en pausa. Te contactaremos para retomar el proceso.'; ?>
                </div>
            <?php else: ?>
                <div class="track-steps">
                    <?php foreach ($funnel as $i => $step): ?>
                        <?php
                        $cls = 'track-step';
                        if ($currentIndex !== false) {
                            if ($i < $currentIndex) $cls .= ' done';
                            if ($i === $currentIndex) $cls .= ' current';
                        }
                        ?>
                        <div class="<?php echo $cls; ?>">
                            <div class="track-dot"><?php echo $i < $currentIndex ? '✓' : ($i + 1); ?></div>
                            <span class="track-label"><?php echo e($stepLabels[$step]); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($nextAppointment): ?>
                <div class="form-section" style="margin-top: 20px;">
                    <h2>📅 Próxima cita</h2>
                    <p><strong><?php echo format_date($nextAppointment['appointment_date'], 'd/m/Y H:i'); ?></strong></p>
                    <?php if ($nextAppointment['location']): ?>
                        <p style="color: var(--gray-600); font-size: 14px;">Lugar: <?php echo e($nextAppointment['location']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($statusHistory)): ?>
                <div class="form-section" style="margin-top: 20px;">
                    <h2>🕘 Historial reciente</h2>
                    <ul class="info-list">
                        <?php foreach (array_slice($statusHistory, 0, 5) as $h): ?>
                            <li>
                                <span class="info-label"><?php echo format_date($h['changed_at'], 'd/m/Y H:i'); ?></span>
                                <span class="info-value">
                                    <?php echo $h['from_status'] ? e(status_label($h['from_status'])) . ' → ' : ''; ?>
                                    <?php echo e(status_label($h['to_status'])); ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form-footer">
                <p>¿Dudas? Contáctanos por WhatsApp o visita nuestras oficinas.</p>
                <p style="margin-top: 10px;">
                    <a href="/seguimiento" style="color: var(--senati-blue-light); font-weight: 600;">← Nueva consulta</a>
                    · <a href="/" style="color: var(--senati-blue-light); font-weight: 600;">Formulario de registro</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
