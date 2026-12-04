<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Panel de Administración</p>
                <p style="margin-top: 10px; font-size: 14px; opacity: 0.8; font-weight: 300;">Sistema de Gestión de Estudiantes</p>
            </div>

            <?php if (session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/wp-admin/login">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="username">Usuario o Email</label>
                    <input type="text" id="username" name="username" required autofocus placeholder="Ingrese su usuario o email">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required placeholder="Ingrese su contraseña">
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
            </form>

            <div class="login-footer">
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>
        </div>
    </div>
</body>
</html>
