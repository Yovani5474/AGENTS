<?php

namespace App\Controllers;

class PublicController
{
    public function index()
    {
        // Página pública - Formulario para estudiantes (sin login requerido)
        require __DIR__ . '/../Views/public/form.php';
    }

    public function store()
    {
        // Procesar formulario público
        require __DIR__ . '/../Controllers/StudentController.php';
        $studentController = new StudentController();
        $studentController->store();
    }

    /**
     * Formulario público de seguimiento de solicitud
     */
    public function showTracking()
    {
        require __DIR__ . '/../Views/public/track.php';
    }

    /**
     * Consulta el estado de una solicitud verificando DNI + celular
     */
    public function track()
    {
        $dni = preg_replace('/\D/', '', (string)input('document_number', ''));
        $phone = preg_replace('/\D/', '', (string)input('phone_number', ''));

        if (strlen($dni) !== 8 || strlen($phone) < 9) {
            session_put('error', 'Ingrese un DNI válido (8 dígitos) y un celular válido (9 dígitos)');
            redirect(url('/seguimiento'));
        }

        $student = db()->fetchOne(
            "SELECT * FROM students WHERE document_number = ?",
            [$dni]
        );

        // Verificar que el celular coincida (ignorando espacios/guiones)
        if (!$student || preg_replace('/\D/', '', $student['phone_number']) !== $phone) {
            session_put('error', 'No encontramos una solicitud con esos datos. Verifique DNI y celular.');
            redirect(url('/seguimiento'));
        }

        $statusHistory = db()->fetchAll(
            "SELECT * FROM student_status_history WHERE student_id = ? ORDER BY changed_at DESC LIMIT 10",
            [$student['id']]
        );

        $nextAppointment = db()->fetchOne(
            "SELECT * FROM appointments
             WHERE student_id = ? AND status = 'scheduled' AND appointment_date >= NOW()
             ORDER BY appointment_date ASC LIMIT 1",
            [$student['id']]
        );

        require __DIR__ . '/../Views/public/track_result.php';
    }
}
