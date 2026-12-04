<?php

namespace App\Controllers;

class AdminUserController
{
    private const VALID_ROLES = ['super_admin', 'admin', 'advisor', 'auditor'];
    private const VALID_STATUSES = ['active', 'inactive', 'suspended'];

    public function index()
    {
        require_role(['super_admin', 'admin']);

        $users = db()->fetchAll("SELECT * FROM users ORDER BY created_at DESC");

        require __DIR__ . '/../Views/users/index.php';
    }

    public function create()
    {
        require_role(['super_admin']);

        require __DIR__ . '/../Views/users/create.php';
    }

    public function store()
    {
        require_role(['super_admin']);

        $data = $this->validateInput(true);
        if (!$data) {
            redirect(url('/wp-admin/users/create'));
        }

        db()->execute(
            "INSERT INTO users (username, email, password_hash, full_name, role, status, created_by)
             VALUES (?, ?, ?, ?, ?, 'active', ?)",
            [
                $data['username'],
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['full_name'],
                $data['role'],
                session('user_id'),
            ]
        );

        audit_log('create', 'users', 'user', db()->lastInsertId(), null, $data);

        session_put('success', 'Usuario creado exitosamente');
        redirect(url('/wp-admin/users'));
    }

    public function edit($id)
    {
        require_role(['super_admin']);

        $user = db()->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) {
            abort(404, 'Usuario no encontrado');
        }

        require __DIR__ . '/../Views/users/edit.php';
    }

    public function update($id)
    {
        require_role(['super_admin']);

        $user = db()->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) {
            abort(404, 'Usuario no encontrado');
        }

        $data = $this->validateInput(false, $id);
        if (!$data) {
            redirect(url("/wp-admin/users/$id/edit"));
        }

        $password = trim((string)input('password', ''));
        if ($password !== '') {
            if (strlen($password) < 8) {
                session_put('error', 'La contraseña debe tener al menos 8 caracteres');
                redirect(url("/wp-admin/users/$id/edit"));
            }
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        db()->execute(
            "UPDATE users SET username = ?, email = ?, full_name = ?, role = ?, status = ?,
             password_hash = COALESCE(?, password_hash), updated_by = ?
             WHERE id = ?",
            [
                $data['username'],
                $data['email'],
                $data['full_name'],
                $data['role'],
                $data['status'],
                $data['password_hash'] ?? null,
                session('user_id'),
                $id,
            ]
        );

        audit_log('update', 'users', 'user', $id, null, $data);

        session_put('success', 'Usuario actualizado exitosamente');
        redirect(url('/wp-admin/users'));
    }

    public function toggleStatus($id)
    {
        require_role(['super_admin']);

        $user = db()->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) {
            abort(404, 'Usuario no encontrado');
        }

        if ((int)$user['id'] === (int)session('user_id')) {
            session_put('error', 'No puede desactivar su propia cuenta');
            redirect(url('/wp-admin/users'));
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';

        db()->execute(
            "UPDATE users SET status = ?, updated_by = ? WHERE id = ?",
            [$newStatus, session('user_id'), $id]
        );

        audit_log('toggle_status', 'users', 'user', $id,
            ['status' => $user['status']],
            ['status' => $newStatus]
        );

        session_put('success', 'Estado del usuario actualizado a: ' . $newStatus);
        redirect(url('/wp-admin/users'));
    }

    private function validateInput($isCreate, $excludeId = null)
    {
        $username = trim((string)input('username', ''));
        $email = trim((string)input('email', ''));
        $fullName = trim((string)input('full_name', ''));
        $role = input('role');
        $status = input('status', 'active');

        $errors = [];

        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            $errors[] = 'Usuario inválido (3-50 caracteres: letras, números, _ . -)';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email inválido';
        }
        if ($fullName === '') {
            $errors[] = 'El nombre completo es obligatorio';
        }
        if (!in_array($role, self::VALID_ROLES, true)) {
            $errors[] = 'Rol inválido';
        }
        if ($isCreate && strlen((string)input('password', '')) < 8) {
            $errors[] = 'La contraseña debe tener al menos 8 caracteres';
        }
        if (!$isCreate && !in_array($status, self::VALID_STATUSES, true)) {
            $errors[] = 'Estado inválido';
        }

        // Unicidad de username/email
        if (!$errors) {
            $existing = db()->fetchOne(
                "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?",
                [$username, $email, $excludeId ?? 0]
            );
            if ($existing) {
                $errors[] = 'Ya existe un usuario con ese nombre de usuario o email';
            }
        }

        if ($errors) {
            session_put('error', implode('. ', $errors));
            return null;
        }

        $data = [
            'username' => $username,
            'email' => $email,
            'full_name' => $fullName,
            'role' => $role,
            'status' => $isCreate ? 'active' : $status,
        ];

        if ($isCreate) {
            $data['password'] = input('password');
        }

        return $data;
    }
}
