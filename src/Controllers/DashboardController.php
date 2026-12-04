<?php

namespace App\Controllers;

use App\Services\AlertService;

class DashboardController
{
    public function index()
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        AlertService::generate();

        $db = db();

        $totalStudents = (int)$db->fetchOne("SELECT COUNT(*) AS c FROM students")['c'];
        $enrolled = (int)$db->fetchOne("SELECT COUNT(*) AS c FROM students WHERE status = 'enrolled'")['c'];
        $conversionRate = $totalStudents > 0 ? round($enrolled / $totalStudents * 100, 1) : 0;

        $stats = [
            'total_students' => $totalStudents,
            'enrolled' => $enrolled,
            'conversion_rate' => $conversionRate,
            'calls_today' => (int)$db->fetchOne("SELECT COUNT(*) AS c FROM communications WHERE communication_type = 'call' AND DATE(created_at) = CURDATE()")['c'],
            'contacted_week' => (int)$db->fetchOne("SELECT COUNT(*) AS c FROM students WHERE status IN ('contacted','scheduled','enrolled') AND updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['c'],
            'appointments_today' => (int)$db->fetchOne("SELECT COUNT(*) AS c FROM appointments WHERE DATE(appointment_date) = CURDATE() AND status = 'scheduled'")['c'],
            'pending_attention' => (int)$db->fetchOne("SELECT COUNT(*) AS c FROM students WHERE status IN ('pending','received','in_review')")['c'],
        ];

        // Conteo por estado
        $byStatus = $db->fetchAll(
            "SELECT status, COUNT(*) AS c FROM students GROUP BY status ORDER BY c DESC"
        );

        // Top carreras
        $byCareer = $db->fetchAll(
            "SELECT career_interest, COUNT(*) AS c FROM students
             WHERE career_interest IS NOT NULL AND career_interest != ''
             GROUP BY career_interest ORDER BY c DESC LIMIT 8"
        );

        // Distribución geográfica (departamentos)
        $byDepartment = $db->fetchAll(
            "SELECT department, COUNT(*) AS c FROM students
             WHERE department IS NOT NULL AND department != ''
             GROUP BY department ORDER BY c DESC LIMIT 8"
        );

        // Tendencia últimos 30 días
        $trend = $db->fetchAll(
            "SELECT DATE(created_at) AS day, COUNT(*) AS c FROM students
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
             GROUP BY DATE(created_at) ORDER BY day"
        );

        // Alertas visibles: no resueltas y no cerradas temporalmente
        $alerts = $db->fetchAll(
            "SELECT * FROM alerts
             WHERE is_resolved = false
               AND (dismissed_until IS NULL OR dismissed_until <= NOW())
             ORDER BY FIELD(alert_type, 'critical', 'important', 'informational'), created_at DESC
             LIMIT 15"
        );

        require __DIR__ . '/../Views/dashboard/index.php';
    }

    public function resolveAlert($id)
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        $alert = db()->fetchOne("SELECT * FROM alerts WHERE id = ?", [$id]);
        if ($alert && !$alert['is_resolved']) {
            if ($alert['alert_type'] === 'critical') {
                session_put('error', 'Las alertas críticas solo desaparecen al resolver el problema');
                redirect(url('/wp-admin/dashboard'));
            }
            db()->execute(
                "UPDATE alerts SET is_resolved = true, resolved_at = NOW(), resolved_by = ? WHERE id = ?",
                [session('user_id'), $id]
            );
            audit_log('alert_resolve', 'alerts', 'alert', $id);
        }

        redirect(url('/wp-admin/dashboard'));
    }

    /**
     * Cierre temporal de alertas:
     * - important: reaparece después de 1 hora
     * - informational: se archiva (resuelta) permanentemente
     * - critical: no descartable
     */
    public function dismissAlert($id)
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        $alert = db()->fetchOne("SELECT * FROM alerts WHERE id = ?", [$id]);
        if (!$alert || $alert['is_resolved'] || !$alert['is_dismissible']) {
            redirect(url('/wp-admin/dashboard'));
        }

        if ($alert['alert_type'] === 'important') {
            db()->execute(
                "UPDATE alerts SET dismissed_at = NOW(), dismissed_until = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?",
                [$id]
            );
            audit_log('alert_dismiss', 'alerts', 'alert', $id, null, ['reappear_at' => '+1 hour']);
            session_put('success', 'Alerta cerrada. Reaparecerá en 1 hora si el problema persiste.');
        } else {
            db()->execute(
                "UPDATE alerts SET is_resolved = true, resolved_at = NOW(), resolved_by = ?, dismissed_at = NOW() WHERE id = ?",
                [session('user_id'), $id]
            );
            audit_log('alert_dismiss', 'alerts', 'alert', $id);
            session_put('success', 'Alerta descartada y archivada.');
        }

        redirect(url('/wp-admin/dashboard'));
    }
}
