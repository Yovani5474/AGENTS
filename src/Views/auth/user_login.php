<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Iniciar Sesión</p>
                <p style="margin-top: 10px; font-size: 13px; opacity: 0.8; font-weight: 300;">Ingresa para acceder al formulario de estudiantes</p>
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

            <form method="POST" action="/login">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="login">Usuario, Email o Celular</label>
                    <input type="text" id="login" name="login" required autofocus placeholder="Ingresa tu usuario, email o celular">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña">
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
            </form>

            <div class="login-footer">
                <p>¿No tienes cuenta? <a href="/register">Crear cuenta</a></p>
            </div>
        </div>
    </div>
</body>
</html>
