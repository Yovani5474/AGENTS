<?php

namespace App\Services;

class AlertService
{
    /**
     * Genera alertas del sistema y marca como resueltas las que ya no aplican.
     * Cada tipo de alerta se identifica por su título fijo.
     *
     * Prioridades según readme.md:
     * - critical: pendiente >48h, citas de hoy sin atender, intentos fallidos de login
     * - important: pendiente >24h, citas de mañana, estudiantes sin calificación,
     *   estudiantes que requieren seguimiento
     * - informational: nuevos estudiantes/usuarios del día
     */
    public static function generate()
    {
        self::pendingAlerts();
        self::appointmentsAlerts();
        self::followUpAlerts();
        self::unratedAlerts();
        self::newRegistrationsAlerts();
        self::failedLoginsAlerts();
    }

    /**
     * Upsert de una alerta: actualiza la descripción si ya existe una sin resolver,
     * la crea si no existe, y la resuelve si $count es 0.
     */
    private static function upsert($type, $title, $description, $count, $actionUrl = null)
    {
        $existing = db()->fetchOne(
            "SELECT id FROM alerts WHERE title = ? AND is_resolved = false ORDER BY id DESC LIMIT 1",
            [$title]
        );

        if ($count <= 0) {
            if ($existing) {
                db()->execute(
                    "UPDATE alerts SET is_resolved = true, resolved_at = NOW() WHERE id = ?",
                    [$existing['id']]
                );
            }
            return;
        }

        if ($existing) {
            db()->execute(
                "UPDATE alerts SET description = ?, alert_type = ?, action_url = ?, is_dismissible = ? WHERE id = ?",
                [$description, $type, $actionUrl, $type !== 'critical', $existing['id']]
            );
            return;
        }

        db()->execute(
            "INSERT INTO alerts (alert_type, title, description, module, action_url, is_dismissible)
             VALUES (?, ?, ?, 'dashboard', ?, ?)",
            [$type, $title, $description, $actionUrl, $type !== 'critical']
        );
    }

    private static function pendingAlerts()
    {
        $critical = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM students
             WHERE status IN ('pending', 'received', 'in_review')
               AND created_at < DATE_SUB(NOW(), INTERVAL 48 HOUR)"
        )['c'];

        self::upsert(
            'critical',
            'Solicitudes pendientes por más de 48 horas',
            "Hay $critical solicitud(es) sin atención por más de 48 horas.",
            $critical,
            '/wp-admin/students?status=pending'
        );

        $important = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM students
             WHERE status IN ('pending', 'received', 'in_review')
               AND created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)
               AND created_at >= DATE_SUB(NOW(), INTERVAL 48 HOUR)"
        )['c'];

        self::upsert(
            'important',
            'Solicitudes pendientes por más de 24 horas',
            "Hay $important solicitud(es) pendiente(s) por más de 24 horas.",
            $important,
            '/wp-admin/students?status=pending'
        );
    }

    private static function appointmentsAlerts()
    {
        $today = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM appointments
             WHERE status = 'scheduled'
               AND DATE(appointment_date) = CURDATE()"
        )['c'];

        self::upsert(
            'critical',
            'Citas agendadas para hoy sin atender',
            "Hay $today cita(s) programada(s) para hoy que aún no han sido atendidas.",
            $today,
            '/wp-admin/students'
        );

        $tomorrow = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM appointments
             WHERE status = 'scheduled'
               AND DATE(appointment_date) = DATE_ADD(CURDATE(), INTERVAL 1 DAY)"
        )['c'];

        self::upsert(
            'important',
            'Citas agendadas para mañana',
            "Hay $tomorrow cita(s) programada(s) para mañana.",
            $tomorrow,
            '/wp-admin/students'
        );
    }

    private static function followUpAlerts()
    {
        // Contactados hace más de 3 días sin cita agendada: requieren seguimiento
        $count = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM students s
             WHERE s.status = 'contacted'
               AND s.updated_at < DATE_SUB(NOW(), INTERVAL 3 DAY)
               AND NOT EXISTS (
                   SELECT 1 FROM appointments a
                   WHERE a.student_id = s.id
                     AND a.status = 'scheduled'
                     AND a.appointment_date >= NOW()
               )"
        )['c'];

        self::upsert(
            'important',
            'Estudiantes que requieren seguimiento',
            "Hay $count estudiante(s) contactado(s) sin seguimiento ni cita agendada.",
            $count,
            '/wp-admin/students?status=contacted'
        );
    }

    private static function unratedAlerts()
    {
        $count = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM students
             WHERE interest_level IS NULL
               AND status NOT IN ('rejected', 'enrolled')"
        )['c'];

        self::upsert(
            'important',
            'Solicitudes sin calificación de interés',
            "Hay $count solicitud(es) sin calificación de interés completada.",
            $count,
            '/wp-admin/students'
        );
    }

    private static function newRegistrationsAlerts()
    {
        $students = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM students WHERE DATE(created_at) = CURDATE()"
        )['c'];

        $accounts = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM user_accounts WHERE DATE(created_at) = CURDATE()"
        )['c'];

        $users = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM users WHERE DATE(created_at) = CURDATE()"
        )['c'];

        self::upsert(
            'informational',
            'Nuevos estudiantes registrados hoy',
            "Se registraron $students estudiante(s) nuevo(s) hoy.",
            $students,
            '/wp-admin/students'
        );

        $newAccounts = $accounts + $users;
        self::upsert(
            'informational',
            'Nuevos usuarios registrados hoy',
            "Se registraron $newAccounts cuenta(s)/usuario(s) nuevo(s) hoy.",
            $newAccounts,
            '/wp-admin/users'
        );
    }

    private static function failedLoginsAlerts()
    {
        $count = db()->fetchOne(
            "SELECT COUNT(*) AS c FROM audit_logs
             WHERE action = 'login_failed'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)"
        )['c'];

        self::upsert(
            'critical',
            'Intentos fallidos de inicio de sesión',
            "Se detectaron $count intento(s) fallido(s) de login en la última hora.",
            $count >= 5 ? $count : 0,
            '/wp-admin/users'
        );
    }
}
