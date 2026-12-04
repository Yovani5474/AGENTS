<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Solicitud - SENATI Digital</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="public-page">
    <div class="public-container" style="max-width: 560px;">
        <div class="public-header">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Seguimiento de tu solicitud</p>
            </div>
        </div>

        <div class="form-container">
            <?php if (session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>
                    <?php session_forget('error'); ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <h2>Consulta tu estado</h2>
                <p style="color: var(--gray-600); font-size: 14px; margin-bottom: 20px;">
                    Ingresa tu DNI y el celular que registraste para ver el estado actual de tu solicitud.
                </p>
                <form method="POST" action="/seguimiento">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="document_number">DNI</label>
                        <input type="text" id="document_number" name="document_number" required maxlength="8" pattern="[0-9]{8}" placeholder="8 dígitos" inputmode="numeric">
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Celular registrado</label>
                        <input type="tel" id="phone_number" name="phone_number" required maxlength="9" pattern="[0-9]{9}" placeholder="9 dígitos" inputmode="numeric">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Consultar estado</button>
                </form>
            </div>

            <div class="form-footer">
                <p>¿Aún no te registras? <a href="/" style="color: var(--senati-blue-light); font-weight: 600;">Completa el formulario de registro</a></p>
            </div>
        </div>
    </div>
</body>
</html>
