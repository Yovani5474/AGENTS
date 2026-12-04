<?php

namespace App\Controllers;

class AuthController
{
    public function showLoginForm()
    {
        if (auth()) {
            redirect(url('/wp-admin/dashboard'));
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
        $username = input('username');
        $password = input('password');

        $user = db()->fetchOne(
            "SELECT * FROM users WHERE username = ? OR email = ?",
            [$username, $username]
        );

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status'] !== 'active') {
                session_put('error', 'Su cuenta está ' . ($user['status'] === 'suspended' ? 'suspendida' : 'inactiva') . '. Contacte al administrador.');
                redirect(url('/wp-admin'));
            }

            session_put('user_id', $user['id']);
            session_put('user_name', $user['full_name']);
            session_put('user_role', $user['role']);

            // Actualizar último login
            db()->execute(
                "UPDATE users SET last_login = NOW() WHERE id = ?",
                [$user['id']]
            );

            redirect(url('/wp-admin/dashboard'));
        } else {
            audit_log('login_failed', 'auth', 'user', null, null, ['username' => $username]);
            session_put('error', 'Credenciales inválidas');
            redirect(url('/wp-admin'));
        }
    }

    public function logout()
    {
        session_forget('user_id');
        session_forget('user_name');
        session_forget('user_role');
        redirect(url('/wp-admin'));
    }
}
