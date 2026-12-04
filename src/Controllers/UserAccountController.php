<?php

namespace App\Controllers;

class UserAccountController
{
    public function showRegisterForm()
    {
        if (user_authenticated()) {
            redirect(url('/'));
        }
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function showLoginForm()
    {
        if (user_authenticated()) {
            redirect(url('/'));
        }
        require __DIR__ . '/../Views/auth/user_login.php';
    }

    public function register()
    {
        try {
            $username = input('username');
            $email = input('email');
            $phone_number = input('phone_number');
            $password = input('password');
            $password_confirm = input('password_confirm');
            $full_name = input('full_name');

            // Validar campos requeridos
            $required = ['username', 'email', 'phone_number', 'password', 'password_confirm', 'full_name'];
            foreach ($required as $field) {
                if (empty(input($field))) {
                    session_put('error', "El campo $field es obligatorio");
                    redirect(url('/register'));
                }
            }

            // Validar nombre completo (solo letras y espacios)
            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $full_name)) {
                session_put('error', 'El nombre completo solo debe contener letras y espacios');
                redirect(url('/register'));
            }

            if (strlen($full_name) < 3 || strlen($full_name) > 100) {
                session_put('error', 'El nombre completo debe tener entre 3 y 100 caracteres');
                redirect(url('/register'));
            }

            // Validar nombre de usuario (solo letras, números y guiones bajos)
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                session_put('error', 'El nombre de usuario solo puede contener letras, números y guiones bajos');
                redirect(url('/register'));
            }

            if (strlen($username) < 4 || strlen($username) > 20) {
                session_put('error', 'El nombre de usuario debe tener entre 4 y 20 caracteres');
                redirect(url('/register'));
            }

            // Validar formato de correo electrónico
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                session_put('error', 'El correo electrónico no tiene un formato válido');
                redirect(url('/register'));
            }

            if (strlen($email) > 100) {
                session_put('error', 'El correo electrónico es demasiado largo');
                redirect(url('/register'));
            }

            // Validar dominio del correo (rechazar dominios temporales)
            $temporaryDomains = [
                'tempmail.com', 'guerrillamail.com', 'mailinator.com', '10minutemail.com',
                'throwawaymail.com', 'fakeinbox.com', 'getairmail.com', 'yopmail.com',
                'sharklasers.com', 'guerrillamailblock.com', 'maildrop.cc', 'temp-mail.org'
            ];
            $emailDomain = substr(strrchr($email, "@"), 1);
            if (in_array(strtolower($emailDomain), $temporaryDomains)) {
                session_put('error', 'No se permiten correos temporales. Usa un correo real como Gmail, Outlook, etc.');
                redirect(url('/register'));
            }

            // Validar que el dominio tenga registros MX (correo real)
            if (!checkdnsrr($emailDomain, 'MX')) {
                session_put('error', 'El dominio del correo no es válido. Usa un correo real como Gmail, Outlook, etc.');
                redirect(url('/register'));
            }

            // Validar formato de celular peruano (9 dígitos, empieza con 9)
            if (!preg_match('/^9[0-9]{8}$/', $phone_number)) {
                session_put('error', 'El número de celular debe tener 9 dígitos y empezar con 9 (formato Perú)');
                redirect(url('/register'));
            }

            // Validar que el número sea de una operadora peruana válida
            $prefix = substr($phone_number, 1, 2);
            $validPrefixes = [
                '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', // Claro
                '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', // Claro
                '80', '81', '82', '83', '84', '85', '86', '87', '88', '89', // Claro
                '90', '91', '92', '93', '94', '95', '96', '97', '98', '99', // Movistar
                '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', // Movistar
                '40', '41', '42', '43', '44', '45', '46', '47', '48', '49', // Movistar
                '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', // Entel
                '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', // Entel
                '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', // Bitel
            ];

            if (!in_array($prefix, $validPrefixes)) {
                session_put('error', 'El número de celular no pertenece a una operadora peruana válida (Claro, Movistar, Entel, Bitel)');
                redirect(url('/register'));
            }

            // Validar que no sea un número conocido inválido o de prueba
            $invalidRanges = ['900000000', '999999999', '911111111', '912345678', '988888888'];
            if (in_array($phone_number, $invalidRanges)) {
                session_put('error', 'El número de celular no es válido');
                redirect(url('/register'));
            }

            // Validar que las contraseñas coincidan
            if ($password !== $password_confirm) {
                session_put('error', 'Las contraseñas no coinciden');
                redirect(url('/register'));
            }

            // Validar longitud de contraseña
            if (strlen($password) < 6) {
                session_put('error', 'La contraseña debe tener al menos 6 caracteres');
                redirect(url('/register'));
            }

            if (strlen($password) > 50) {
                session_put('error', 'La contraseña es demasiado larga');
                redirect(url('/register'));
            }

            // Verificar si el username ya existe
            $existingUser = db()->fetchOne(
                "SELECT id FROM user_accounts WHERE username = ?",
                [$username]
            );

            if ($existingUser) {
                session_put('error', 'El nombre de usuario ya está en uso');
                redirect(url('/register'));
            }

            // Verificar si el email ya existe
            $existingEmail = db()->fetchOne(
                "SELECT id FROM user_accounts WHERE email = ?",
                [$email]
            );

            if ($existingEmail) {
                session_put('error', 'El correo electrónico ya está registrado');
                redirect(url('/register'));
            }

            // Verificar si el teléfono ya existe
            $existingPhone = db()->fetchOne(
                "SELECT id FROM user_accounts WHERE phone_number = ?",
                [$phone_number]
            );

            if ($existingPhone) {
                session_put('error', 'El número de celular ya está registrado');
                redirect(url('/register'));
            }

            // Generar códigos de verificación
            $emailCode = $this->generateVerificationCode();
            $phoneCode = $this->generateVerificationCode();

            // Hash de la contraseña
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Generar token de verificación
            $verificationToken = bin2hex(random_bytes(32));
            $verificationExpires = date('Y-m-d H:i:s', strtotime('+24 hours'));

            // Insertar usuario con códigos de verificación
            db()->execute(
                "INSERT INTO user_accounts (
                    username, email, phone_number, password_hash, full_name,
                    email_code, phone_code, verification_token, verification_expires_at, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $username,
                    $email,
                    $phone_number,
                    $passwordHash,
                    $full_name,
                    $emailCode,
                    $phoneCode,
                    $verificationToken,
                    $verificationExpires,
                    'pending' // Estado pendiente hasta verificar
                ]
            );

            // Guardar el email y teléfono en sesión para el siguiente paso
            session_put('register_email', $email);
            session_put('register_phone', $phone_number);
            session_put('register_full_name', $full_name);

            // Enviar códigos de verificación (real)
            $emailSent = $this->sendVerificationEmail($email, $emailCode, $full_name);
            $smsSent = $this->sendVerificationSMS($phone_number, $phoneCode, $full_name);

            if (!$emailSent && !$smsSent) {
                session_put('warning', 'Cuenta creada pero no se pudieron enviar los códigos. Verifica los logs para más información.');
            } else {
                session_put('success', 'Cuenta creada. Verifica tu correo y celular para continuar.');
            }

            redirect(url('/verify'));
        } catch (Exception $e) {
            session_put('error', 'Error al crear la cuenta: ' . $e->getMessage());
            redirect(url('/register'));
        }
    }

    public function showVerifyForm()
    {
        if (!session('register_email')) {
            redirect(url('/register'));
        }
        require __DIR__ . '/../Views/auth/verify.php';
    }

    public function verify()
    {
        $emailCode = input('email_code');
        $phoneCode = input('phone_code');

        if (empty($emailCode) || empty($phoneCode)) {
            session_put('error', 'Debes ingresar ambos códigos de verificación');
            redirect(url('/verify'));
        }

        // Validar formato de códigos (6 dígitos)
        if (!preg_match('/^[0-9]{6}$/', $emailCode) || !preg_match('/^[0-9]{6}$/', $phoneCode)) {
            session_put('error', 'Los códigos deben tener exactamente 6 dígitos');
            redirect(url('/verify'));
        }

        $email = session('register_email');
        $phone = session('register_phone');

        // Buscar usuario por email
        $user = db()->fetchOne(
            "SELECT * FROM user_accounts WHERE email = ? AND phone_number = ?",
            [$email, $phone]
        );

        if (!$user) {
            session_put('error', 'Usuario no encontrado');
            redirect(url('/register'));
        }

        // Verificar códigos
        if ($user['email_code'] !== $emailCode || $user['phone_code'] !== $phoneCode) {
            // Incrementar contador de intentos fallidos
            $attempts = ($user['verification_attempts'] ?? 0) + 1;

            if ($attempts >= 5) {
                // Bloquear temporalmente
                db()->execute(
                    "UPDATE user_accounts SET 
                        verification_attempts = ?,
                        verification_blocked_until = DATE_ADD(NOW(), INTERVAL 30 MINUTE)
                    WHERE id = ?",
                    [$attempts, $user['id']]
                );
                session_put('error', 'Demasiados intentos fallidos. Intenta nuevamente en 30 minutos.');
                redirect(url('/verify'));
            } else {
                db()->execute(
                    "UPDATE user_accounts SET verification_attempts = ? WHERE id = ?",
                    [$attempts, $user['id']]
                );
                $remaining = 5 - $attempts;
                session_put('error', "Códigos de verificación incorrectos. Intentos restantes: $remaining");
                redirect(url('/verify'));
            }
        }

        // Verificar si está bloqueado temporalmente
        if ($user['verification_blocked_until'] && strtotime($user['verification_blocked_until']) > time()) {
            $blockedUntil = date('H:i', strtotime($user['verification_blocked_until']));
            session_put('error', "Cuenta bloqueada temporalmente. Intenta nuevamente después de las $blockedUntil");
            redirect(url('/verify'));
        }

        // Verificar si los códigos no han expirado
        if (strtotime($user['verification_expires_at']) < time()) {
            session_put('error', 'Los códigos de verificación han expirado. Por favor reenvía los códigos.');
            redirect(url('/verify'));
        }

        // Activar cuenta
        db()->execute(
            "UPDATE user_accounts SET 
                email_verified = TRUE, 
                phone_verified = TRUE, 
                status = 'active',
                email_code = NULL,
                phone_code = NULL,
                verification_attempts = 0,
                verification_blocked_until = NULL
            WHERE id = ?",
            [$user['id']]
        );

        // Limpiar sesión temporal
        session_forget('register_email');
        session_forget('register_phone');
        session_forget('register_full_name');

        session_put('success', 'Cuenta verificada exitosamente. Ahora puedes iniciar sesión.');
        redirect(url('/login'));
    }

    public function resendVerification()
    {
        $email = session('register_email');
        $phone = session('register_phone');
        $fullName = session('register_full_name');

        if (!$email || !$phone) {
            session_put('error', 'Sesión expirada. Por favor regístrate nuevamente.');
            redirect(url('/register'));
        }

        // Buscar usuario
        $user = db()->fetchOne(
            "SELECT * FROM user_accounts WHERE email = ? AND phone_number = ?",
            [$email, $phone]
        );

        if (!$user) {
            session_put('error', 'Usuario no encontrado');
            redirect(url('/register'));
        }

        // Generar nuevos códigos
        $newEmailCode = $this->generateVerificationCode();
        $newPhoneCode = $this->generateVerificationCode();

        // Actualizar códigos y fecha de expiración
        db()->execute(
            "UPDATE user_accounts SET 
                email_code = ?,
                phone_code = ?,
                verification_expires_at = ?
            WHERE id = ?",
            [
                $newEmailCode,
                $newPhoneCode,
                date('Y-m-d H:i:s', strtotime('+24 hours')),
                $user['id']
            ]
        );

        // Enviar nuevos códigos
        $emailSent = $this->sendVerificationEmail($email, $newEmailCode, $fullName);
        $smsSent = $this->sendVerificationSMS($phone, $newPhoneCode, $fullName);

        if ($emailSent || $smsSent) {
            session_put('success', 'Nuevos códigos enviados exitosamente');
        } else {
            session_put('warning', 'No se pudieron enviar los códigos. Verifica los logs.');
        }

        redirect(url('/verify'));
    }

    private function generateVerificationCode()
    {
        return str_pad(rand(0, 999999), 6, '0');
    }

    private function sendVerificationEmail($email, $code, $fullName)
    {
        try {
            // Verificar si PHPMailer está disponible
            if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                logger("PHPMailer no está disponible. Usando modo desarrollo.", 'warning');
                logger("Código de verificación EMAIL para $email: $code", 'info');
                return false;
            }

            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // Configuración SMTP desde .env
            $mail->isSMTP();
            $mail->Host = config('mail.host');
            $mail->SMTPAuth = true;
            $mail->Username = config('mail.username');
            $mail->Password = config('mail.password');
            $mail->SMTPSecure = config('mail.encryption');
            $mail->Port = config('mail.port');

            // Remitente y destinatario
            $mail->setFrom(config('mail.from_address'), config('mail.from_name'));
            $mail->addAddress($email, $fullName);

            // Contenido del email
            $mail->isHTML(true);
            $mail->Subject = 'Código de Verificación - SENATI Digital';
            $mail->Body = "
                <h2>Bienvenido a SENATI Digital</h2>
                <p>Hola <strong>$fullName</strong>,</p>
                <p>Tu código de verificación es: <strong style='font-size: 24px; color: #1e3a5f;'>$code</strong></p>
                <p>Este código expirará en 24 horas.</p>
                <p>Si no solicitaste este código, ignora este mensaje.</p>
                <hr>
                <p style='color: #666; font-size: 12px;'>Este es un mensaje automático de SENATI Digital.</p>
            ";
            $mail->AltBody = "Tu código de verificación es: $code";

            $mail->send();
            logger("Email enviado exitosamente a $email", 'info');
            return true;

        } catch (\Exception $e) {
            logger("Error al enviar email a $email: " . $e->getMessage(), 'error');
            logger("Código de verificación EMAIL para $email: $code (fallback)", 'info');
            return false;
        }
    }

    private function sendVerificationSMS($phone, $code, $fullName)
    {
        try {
            // Verificar si Twilio está disponible
            if (!class_exists('Twilio\Rest\Client')) {
                logger("Twilio no está disponible. Usando modo desarrollo.", 'warning');
                logger("Código de verificación SMS para $phone: $code", 'info');
                return false;
            }

            $sid = config('twilio.account_sid');
            $token = config('twilio.auth_token');
            $twilioPhone = config('twilio.phone_number');

            if (empty($sid) || $sid === 'your_account_sid') {
                logger("Twilio no está configurado. Usando modo desarrollo.", 'warning');
                logger("Código de verificación SMS para $phone: $code", 'info');
                return false;
            }

            $twilio = new \Twilio\Rest\Client($sid, $token);

            $message = $twilio->messages->create(
                '+51' . $phone, // Formato Perú
                $twilioPhone,
                [
                    'body' => "SENATI: Tu código de verificación es $code. Expira en 24h."
                ]
            );

            logger("SMS enviado exitosamente a $phone. SID: " . $message->sid, 'info');
            return true;

        } catch (\Exception $e) {
            logger("Error al enviar SMS a $phone: " . $e->getMessage(), 'error');
            logger("Código de verificación SMS para $phone: $code (fallback)", 'info');
            return false;
        }
    }

    public function login()
    {
        $login = input('login'); // Puede ser username, email o phone
        $password = input('password');

        // Buscar usuario por username, email o teléfono
        $user = db()->fetchOne(
            "SELECT * FROM user_accounts WHERE username = ? OR email = ? OR phone_number = ?",
            [$login, $login, $login]
        );

        if ($user && password_verify($password, $user['password_hash'])) {
            // Verificar si la cuenta está activa
            if ($user['status'] !== 'active') {
                session_put('error', 'Tu cuenta está desactivada. Contacta al administrador.');
                redirect(url('/login'));
            }

            // Iniciar sesión
            session_put('user_account_id', $user['id']);
            session_put('user_account_name', $user['full_name']);
            session_put('user_account_username', $user['username']);

            // Actualizar último login
            db()->execute(
                "UPDATE user_accounts SET last_login = NOW() WHERE id = ?",
                [$user['id']]
            );

            session_put('success', '¡Bienvenido! Has iniciado sesión correctamente.');
            redirect(url('/'));
        } else {
            session_put('error', 'Credenciales inválidas');
            redirect(url('/login'));
        }
    }

    public function logout()
    {
        session_forget('user_account_id');
        session_forget('user_account_name');
        session_forget('user_account_username');
        session_put('success', 'Has cerrado sesión correctamente.');
        redirect(url('/login'));
    }
}
