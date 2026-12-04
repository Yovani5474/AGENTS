<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Cuenta - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        .code-input {
            text-align: center;
            font-size: 24px;
            letter-spacing: 8px;
            font-weight: bold;
        }
        .code-valid {
            border-color: #28a745 !important;
            background-color: #d4edda;
        }
        .code-invalid {
            border-color: #dc3545 !important;
            background-color: #f8d7da;
        }
        .countdown {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
        }
        .countdown.warning {
            color: #ffc107;
        }
        .countdown.danger {
            color: #dc3545;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Verificar Cuenta</p>
                <p style="margin-top: 10px; font-size: 13px; opacity: 0.8; font-weight: 300;">Ingresa los códigos enviados a tu correo y celular</p>
            </div>

            <?php if (session('error')): ?>
                <div class="alert alert-danger">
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

            <?php if (session('warning')): ?>
                <div class="alert alert-warning">
                    <?php echo e(session('warning')); ?>
                    <?php session_forget('warning'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/verify" id="verifyForm">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

                <div class="form-group">
                    <label for="email_code">Código de Correo Electrónico</label>
                    <input type="text" id="email_code" name="email_code" required maxlength="6" pattern="[0-9]{6}" placeholder="000000" class="code-input">
                    <small style="color: #666; margin-top: 5px; display: block;">Enviado a: <?php echo e(session('register_email')); ?></small>
                    <div id="email_code_status" style="font-size: 12px; margin-top: 5px;"></div>
                </div>

                <div class="form-group">
                    <label for="phone_code">Código de Celular (SMS)</label>
                    <input type="text" id="phone_code" name="phone_code" required maxlength="6" pattern="[0-9]{6}" placeholder="000000" class="code-input">
                    <small style="color: #666; margin-top: 5px; display: block;">Enviado a: <?php echo e(session('register_phone')); ?></small>
                    <div id="phone_code_status" style="font-size: 12px; margin-top: 5px;"></div>
                </div>

                <div class="countdown" id="countdown">
                    Los códigos expiran en: <span id="timer">24:00:00</span>
                </div>

                <button type="submit" class="btn btn-primary btn-block" id="submitBtn" disabled>Verificar Cuenta</button>
            </form>

            <form method="POST" action="/resend-verification" style="margin-top: 15px;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-secondary btn-block" style="background: #6c757d;">Reenviar Códigos</button>
            </form>

            <div class="login-footer">
                <p>¿No recibiste los códigos? <a href="/register">Registrarse nuevamente</a></p>
            </div>
        </div>
    </div>

    <script>
        let codesValid = {
            email: false,
            phone: false
        };

        function validateCode(inputId, statusId) {
            const input = document.getElementById(inputId);
            const status = document.getElementById(statusId);
            const value = input.value.trim();

            if (value.length === 0) {
                input.classList.remove('code-valid', 'code-invalid');
                status.textContent = '';
                return false;
            }

            if (value.length !== 6) {
                input.classList.remove('code-valid');
                input.classList.add('code-invalid');
                status.textContent = 'Debe tener 6 dígitos';
                status.style.color = '#dc3545';
                return false;
            }

            if (!/^[0-9]{6}$/.test(value)) {
                input.classList.remove('code-valid');
                input.classList.add('code-invalid');
                status.textContent = 'Solo números';
                status.style.color = '#dc3545';
                return false;
            }

            input.classList.remove('code-invalid');
            input.classList.add('code-valid');
            status.textContent = '✓ Formato válido';
            status.style.color = '#28a745';
            return true;
        }

        function checkFormValidity() {
            const emailValid = document.getElementById('email_code').value.length === 6;
            const phoneValid = document.getElementById('phone_code').value.length === 6;
            document.getElementById('submitBtn').disabled = !(emailValid && phoneValid);
        }

        document.getElementById('email_code').addEventListener('input', function() {
            codesValid.email = validateCode('email_code', 'email_code_status');
            checkFormValidity();
        });

        document.getElementById('phone_code').addEventListener('input', function() {
            codesValid.phone = validateCode('phone_code', 'phone_code_status');
            checkFormValidity();
        });

        // Auto-format: solo números
        document.querySelectorAll('.code-input').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

        // Countdown timer (simulado - 24 horas)
        let hours = 23;
        let minutes = 59;
        let seconds = 59;

        function updateCountdown() {
            const timerEl = document.getElementById('timer');
            const countdownEl = document.getElementById('countdown');

            if (seconds < 0) {
                seconds = 59;
                minutes--;
            }

            if (minutes < 0) {
                minutes = 59;
                hours--;
            }

            if (hours < 0) {
                timerEl.textContent = 'EXPIRADO';
                countdownEl.classList.add('danger');
                document.getElementById('submitBtn').disabled = true;
                return;
            }

            const h = hours.toString().padStart(2, '0');
            const m = minutes.toString().padStart(2, '0');
            const s = seconds.toString().padStart(2, '0');
            timerEl.textContent = `${h}:${m}:${s}`;

            if (hours < 1) {
                countdownEl.classList.add('danger');
            } else if (hours < 6) {
                countdownEl.classList.add('warning');
            }

            seconds--;
        }

        setInterval(updateCountdown, 1000);
    </script>
</body>
</html>
