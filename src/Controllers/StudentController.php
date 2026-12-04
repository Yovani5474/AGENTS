<?php

namespace App\Controllers;

class StudentController
{
    public function index()
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        $where = [];
        $params = [];

        $search = trim((string)input('q', ''));
        if ($search !== '') {
            $where[] = "(document_number LIKE ? OR first_name LIKE ? OR last_name_paterno LIKE ? OR last_name_materno LIKE ? OR phone_number LIKE ? OR email LIKE ?)";
            $like = "%$search%";
            array_push($params, $like, $like, $like, $like, $like, $like);
        }

        $status = input('status');
        if ($status && isset(student_statuses()[$status])) {
            $where[] = "status = ?";
            $params[] = $status;
        }

        $career = trim((string)input('career', ''));
        if ($career !== '') {
            $where[] = "career_interest = ?";
            $params[] = $career;
        }

        $interest = input('interest_level');
        if ($interest !== null && $interest !== '' && (int)$interest >= 1 && (int)$interest <= 5) {
            $where[] = "interest_level = ?";
            $params[] = (int)$interest;
        }

        $dateFrom = input('date_from');
        if ($dateFrom) {
            $where[] = "DATE(created_at) >= ?";
            $params[] = $dateFrom;
        }

        $dateTo = input('date_to');
        if ($dateTo) {
            $where[] = "DATE(created_at) <= ?";
            $params[] = $dateTo;
        }

        $sql = "SELECT * FROM students";
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY created_at DESC LIMIT 500";

        $students = db()->fetchAll($sql, $params);

        $careers = db()->fetchAll(
            "SELECT DISTINCT career_interest FROM students WHERE career_interest IS NOT NULL AND career_interest != '' ORDER BY career_interest"
        );

        require __DIR__ . '/../Views/students/index.php';
    }

    public function create()
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        // Obtener carreras
        $careers = db()->fetchAll("SELECT * FROM careers WHERE is_active = true");

        require __DIR__ . '/../Views/students/create.php';
    }

    public function store()
    {
        // Para formulario público, no requiere autenticación
        // Para formulario admin, requiere autenticación
        $isAdmin = auth();

        // Validar campos obligatorios
        $required = ['document_number', 'first_name', 'last_name_paterno', 'phone_number', 'career_interest', 'interest_level'];
        foreach ($required as $field) {
            if (empty(input($field))) {
                session_put('error', "El campo $field es obligatorio");
                if ($isAdmin) {
                    redirect(url('/wp-admin/students/create'));
                } else {
                    redirect(url('/'));
                }
            }
        }

        // Validar nivel de interés (1-5)
        $interestLevel = (int)input('interest_level');
        if ($interestLevel < 1 || $interestLevel > 5) {
            session_put('error', 'El nivel de interés debe estar entre 1 y 5');
            if ($isAdmin) {
                redirect(url('/wp-admin/students/create'));
            } else {
                redirect(url('/'));
            }
        }

        // Insertar estudiante
        $contactMethod = input('contact_method', []);
        $contactMethod = is_array($contactMethod) ? json_encode($contactMethod) : $contactMethod;

        $schedule = input('preferred_schedule');
        if (is_array($schedule)) {
            $schedule = implode(', ', $schedule);
        }

        db()->execute(
            "INSERT INTO students (
                document_type, document_number, first_name, last_name_paterno,
                last_name_materno, phone_number, email, email_provider,
                department, province, district, school, grade_year,
                career_interest, interest_level, contact_method, preferred_schedule,
                guardian_full_name, guardian_dni, guardian_phone, guardian_email, guardian_relationship,
                status, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                input('document_type') ?: 'DNI',
                input('document_number'),
                input('first_name'),
                input('last_name_paterno'),
                input('last_name_materno'),
                input('phone_number'),
                input('email'),
                input('email_provider'),
                input('department'),
                input('province'),
                input('district'),
                input('school'),
                input('grade_year'),
                input('career_interest'),
                $interestLevel,
                $contactMethod,
                $schedule,
                input('guardian_full_name'),
                input('guardian_dni'),
                input('guardian_phone'),
                input('guardian_email'),
                input('guardian_relationship'),
                'pending',
                $isAdmin ? session('user_id') : null
            ]
        );

        // Generar código de seguimiento legible: SEN-000123
        $studentId = db()->lastInsertId();
        if ($studentId) {
            db()->execute(
                "UPDATE students SET tracking_code = ? WHERE id = ?",
                ['SEN-' . str_pad($studentId, 6, '0', STR_PAD_LEFT), $studentId]
            );
        }

        session_put('success', 'Estudiante registrado exitosamente');
        if ($isAdmin) {
            redirect(url('/wp-admin/students'));
        } else {
            redirect(url('/'));
        }
    }

    public function show($id)
    {
        if (!auth()) {
            redirect(url('/wp-admin'));
        }

        $student = db()->fetchOne(
            "SELECT * FROM students WHERE id = ?",
            [$id]
        );

        if (!$student) {
            abort(404, 'Estudiante no encontrado');
        }

        // Obtener historial de estados
        $statusHistory = db()->fetchAll(
            "SELECT * FROM student_status_history WHERE student_id = ? ORDER BY changed_at DESC",
            [$id]
        );

        // Obtener comunicaciones
        $communications = db()->fetchAll(
            "SELECT * FROM communications WHERE student_id = ? ORDER BY created_at DESC LIMIT 10",
            [$id]
        );

        // Obtener citas
        $appointments = db()->fetchAll(
            "SELECT * FROM appointments WHERE student_id = ? ORDER BY appointment_date DESC",
            [$id]
        );

        require __DIR__ . '/../Views/students/show.php';
    }

    public function updateStatus($id)
    {
        require_role(['super_admin', 'admin', 'advisor']);

        $student = db()->fetchOne("SELECT * FROM students WHERE id = ?", [$id]);
        if (!$student) {
            abort(404, 'Estudiante no encontrado');
        }

        $newStatus = input('status');
        $statuses = student_statuses();
        $back = trim((string)input('redirect_to', ''));
        $target = ($back !== '' && strpos($back, '/wp-admin') === 0)
            ? $back
            : url("/wp-admin/students/$id");

        if (!isset($statuses[$newStatus])) {
            session_put('error', 'Estado inválido');
            redirect($target);
        }

        if ($newStatus === $student['status']) {
            session_put('error', 'El estado es el mismo que el actual');
            redirect($target);
        }

        $notes = trim((string)input('notes', ''));

        db()->execute(
            "UPDATE students SET status = ?, updated_by = ? WHERE id = ?",
            [$newStatus, session('user_id'), $id]
        );

        db()->execute(
            "INSERT INTO student_status_history (student_id, from_status, to_status, changed_by, notes)
             VALUES (?, ?, ?, ?, ?)",
            [$id, $student['status'], $newStatus, session('user_id'), $notes ?: null]
        );

        audit_log('status_change', 'students', 'student', $id,
            ['status' => $student['status']],
            ['status' => $newStatus, 'notes' => $notes]
        );

        session_put('success', 'Estado actualizado a: ' . status_label($newStatus));
        redirect($target);
    }

    public function storeCommunication($id)
    {
        require_role(['super_admin', 'admin', 'advisor']);

        $student = db()->fetchOne("SELECT * FROM students WHERE id = ?", [$id]);
        if (!$student) {
            abort(404, 'Estudiante no encontrado');
        }

        $type = input('communication_type');
        $validTypes = ['call', 'whatsapp', 'email', 'sms'];
        if (!in_array($type, $validTypes, true)) {
            session_put('error', 'Tipo de comunicación inválido');
            redirect(url("/wp-admin/students/$id"));
        }

        $direction = input('direction') === 'inbound' ? 'inbound' : 'outbound';
        $commStatus = input('status');
        $validStatuses = ['completed', 'failed', 'pending', 'no_answer'];
        if (!in_array($commStatus, $validStatuses, true)) {
            $commStatus = 'completed';
        }

        db()->execute(
            "INSERT INTO communications (student_id, communication_type, direction, status, phone_number, email_address, notes, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $id,
                $type,
                $direction,
                $commStatus,
                $student['phone_number'],
                $student['email'],
                trim((string)input('notes', '')) ?: null,
                session('user_id'),
            ]
        );

        // Si la comunicación fue exitosa, marcar como contactado si aún no avanzó
        if ($commStatus === 'completed' && in_array($student['status'], ['pending', 'received', 'in_review'], true)) {
            db()->execute("UPDATE students SET status = 'contacted', updated_by = ? WHERE id = ?", [session('user_id'), $id]);
            db()->execute(
                "INSERT INTO student_status_history (student_id, from_status, to_status, changed_by, notes)
                 VALUES (?, ?, 'contacted', ?, ?)",
                [$id, $student['status'], session('user_id'), 'Contacto realizado por ' . $type]
            );
        }

        audit_log('communication', 'communications', 'student', $id,
            null,
            ['type' => $type, 'direction' => $direction, 'status' => $commStatus]
        );

        session_put('success', 'Comunicación registrada');
        redirect(url("/wp-admin/students/$id"));
    }

    public function storeAppointment($id)
    {
        require_role(['super_admin', 'admin', 'advisor']);

        $student = db()->fetchOne("SELECT * FROM students WHERE id = ?", [$id]);
        if (!$student) {
            abort(404, 'Estudiante no encontrado');
        }

        $date = input('appointment_date');
        $timestamp = strtotime($date);
        if (!$timestamp) {
            session_put('error', 'Fecha de cita inválida');
            redirect(url("/wp-admin/students/$id"));
        }

        $duration = (int)input('duration', 30);
        if ($duration <= 0) {
            $duration = 30;
        }

        db()->execute(
            "INSERT INTO appointments (student_id, advisor_id, appointment_date, duration, location, notes, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $id,
                session('user_id'),
                date('Y-m-d H:i:s', $timestamp),
                $duration,
                trim((string)input('location', '')) ?: null,
                trim((string)input('notes', '')) ?: null,
                session('user_id'),
            ]
        );

        if (!in_array($student['status'], ['scheduled', 'enrolled'], true)) {
            db()->execute("UPDATE students SET status = 'scheduled', updated_by = ? WHERE id = ?", [session('user_id'), $id]);
            db()->execute(
                "INSERT INTO student_status_history (student_id, from_status, to_status, changed_by, notes)
                 VALUES (?, ?, 'scheduled', ?, ?)",
                [$id, $student['status'], session('user_id'), 'Cita agendada']
            );
        }

        audit_log('appointment', 'appointments', 'student', $id,
            null,
            ['appointment_date' => date('Y-m-d H:i:s', $timestamp)]
        );

        session_put('success', 'Cita agendada exitosamente');
        redirect(url("/wp-admin/students/$id"));
    }
}
