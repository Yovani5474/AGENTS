<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        .validation-message {
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        .validation-message.valid {
            color: #28a745;
            display: block;
        }
        .validation-message.invalid {
            color: #dc3545;
            display: block;
        }
        .input-valid {
            border-color: #28a745 !important;
        }
        .input-invalid {
            border-color: #dc3545 !important;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Crear Cuenta</p>
                <p style="margin-top: 10px; font-size: 13px; opacity: 0.8; font-weight: 300;">Regístrate para acceder al formulario de estudiantes</p>
            </div>

            <?php if (session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <?php if (session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>
                    <?php session_forget('success'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/register" id="registerForm">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="full_name">Nombres Completos *</label>
                    <input type="text" id="full_name" name="full_name" required placeholder="Ej: Juan Carlos Pérez García">
                    <div id="full_name_validation" class="validation-message"></div>
                </div>

                <div class="form-group">
                    <label for="username">Nombre de Usuario *</label>
                    <input type="text" id="username" name="username" required placeholder="Ej: juanperez123">
                    <div id="username_validation" class="validation-message"></div>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" required placeholder="usuario@gmail.com">
                    <div id="email_validation" class="validation-message"></div>
                    <small style="color: #666; margin-top: 5px; display: block;">Se enviará un código de verificación. No se permiten correos temporales.</small>
                </div>

                <div class="form-group">
                    <label for="phone_number">Número de Celular *</label>
                    <input type="tel" id="phone_number" name="phone_number" required pattern="[0-9]{9}" maxlength="9" placeholder="912345678">
                    <div id="phone_number_validation" class="validation-message"></div>
                    <small style="color: #666; margin-top: 5px; display: block;">Se enviará un SMS con código de verificación. Formato Perú (9 dígitos).</small>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">
                    <div id="password_validation" class="validation-message"></div>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmar Contraseña *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required placeholder="Repite tu contraseña">
                    <div id="password_confirm_validation" class="validation-message"></div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" id="submitBtn" disabled>Crear Cuenta</button>
            </form>

            <div class="login-footer">
                <p>¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
            </div>
        </div>
    </div>

    <script>
        // Validaciones en tiempo real
        const validations = {
            full_name: false,
            username: false,
            email: false,
            phone_number: false,
            password: false,
            password_confirm: false
        };

        function showValidation(fieldId, message, isValid) {
            const el = document.getElementById(fieldId + '_validation');
            const input = document.getElementById(fieldId);

            el.textContent = message;
            el.className = 'validation-message ' + (isValid ? 'valid' : 'invalid');

            if (isValid) {
                input.classList.remove('input-invalid');
                input.classList.add('input-valid');
            } else {
                input.classList.remove('input-valid');
                input.classList.add('input-invalid');
            }

            validations[fieldId] = isValid;
            checkFormValidity();
        }

        function checkFormValidity() {
            const allValid = Object.values(validations).every(v => v);
            document.getElementById('submitBtn').disabled = !allValid;
        }

        // Validar nombre completo
        document.getElementById('full_name').addEventListener('input', function() {
            const value = this.value.trim();
            if (value.length < 3) {
                showValidation('full_name', 'Mínimo 3 caracteres', false);
            } else if (value.length > 100) {
                showValidation('full_name', 'Máximo 100 caracteres', false);
            } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(value)) {
                showValidation('full_name', 'Solo letras y espacios', false);
            } else {
                showValidation('full_name', '✓ Válido', true);
            }
        });

        // Validar nombre de usuario
        document.getElementById('username').addEventListener('input', function() {
            const value = this.value.trim();
            if (value.length < 4) {
                showValidation('username', 'Mínimo 4 caracteres', false);
            } else if (value.length > 20) {
                showValidation('username', 'Máximo 20 caracteres', false);
            } else if (!/^[a-zA-Z0-9_]+$/.test(value)) {
                showValidation('username', 'Solo letras, números y guiones bajos', false);
            } else {
                showValidation('username', '✓ Válido', true);
            }
        });

        // Validar email
        document.getElementById('email').addEventListener('input', function() {
            const value = this.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(value)) {
                showValidation('email', 'Formato de email inválido', false);
            } else if (value.length > 100) {
                showValidation('email', 'Email demasiado largo', false);
            } else {
                showValidation('email', '✓ Válido', true);
            }
        });

        // Validar celular
        document.getElementById('phone_number').addEventListener('input', function() {
            const value = this.value.trim();
            const validPrefixes = [
                '30', '31', '32', '33', '34', '35', '36', '37', '38', '39',
                '50', '51', '52', '53', '54', '55', '56', '57', '58', '59',
                '80', '81', '82', '83', '84', '85', '86', '87', '88', '89',
                '90', '91', '92', '93', '94', '95', '96', '97', '98', '99',
                '10', '11', '12', '13', '14', '15', '16', '17', '18', '19',
                '40', '41', '42', '43', '44', '45', '46', '47', '48', '49',
                '70', '71', '72', '73', '74', '75', '76', '77', '78', '79',
                '20', '21', '22', '23', '24', '25', '26', '27', '28', '29',
                '60', '61', '62', '63', '64', '65', '66', '67', '68', '69'
            ];

            if (!/^9[0-9]{8}$/.test(value)) {
                showValidation('phone_number', 'Debe tener 9 dígitos y empezar con 9', false);
            } else {
                const prefix = value.substring(1, 3);
                if (!validPrefixes.includes(prefix)) {
                    showValidation('phone_number', 'No es una operadora peruana válida', false);
                } else {
                    showValidation('phone_number', '✓ Válido', true);
                }
            }
        });

        // Validar contraseña
        document.getElementById('password').addEventListener('input', function() {
            const value = this.value;
            if (value.length < 6) {
                showValidation('password', 'Mínimo 6 caracteres', false);
            } else if (value.length > 50) {
                showValidation('password', 'Máximo 50 caracteres', false);
            } else {
                showValidation('password', '✓ Válido', true);
            }
            // Revalidar confirmación si ya se escribió
            if (document.getElementById('password_confirm').value) {
                document.getElementById('password_confirm').dispatchEvent(new Event('input'));
            }
        });

        // Validar confirmación de contraseña
        document.getElementById('password_confirm').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;

            if (password !== confirm) {
                showValidation('password_confirm', 'Las contraseñas no coinciden', false);
            } else {
                showValidation('password_confirm', '✓ Coinciden', true);
            }
        });
    </script>
</body>
</html>
