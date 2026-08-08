<?php
require_once __DIR__ . '/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>/views/images/favicon.png">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
* {
    box-sizing: border-box;
}

html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #00c3ff 0%, #ffff1c 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: url('/amorticolombia/views/images/cursor1.png') 0 0, auto;
}

body:active, body:focus {
    cursor: url('/amorticolombia/views/images/cursor2.png') 0 0, auto;
}

.login-container {
    width: 100%;
    max-width: 600px; /* más ancho como el register */
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
    padding: 48px 48px 40px 48px; /* igual que register */
    position: relative;
    overflow: hidden;
}

.login-container::before {
    content: "";
    position: absolute;
    top: -60px;
    left: -60px;
    width: 160px; /* más grande como register */
    height: 160px;
    background: linear-gradient(135deg, #ff512f 0%, #f09819 100%);
    border-radius: 50%;
    opacity: 0.18;
    z-index: 0;
}

.login-logo {
    display: flex;
    justify-content: center;
    margin-bottom: 32px; /* más margen */
    position: relative;
    z-index: 1;
}

.login-logo img {
    max-width: 140px; /* más grande como register */
    height: auto;
    filter: drop-shadow(0 4px 12px rgba(0, 195, 255, 0.35)); /* sombra más intensa */
    border-radius: 12px; /* opcional */
    transition: transform 0.3s ease;
}

.login-logo img:hover {
    transform: scale(1.05);
}

h2 {
    text-align: center;
    font-weight: 800;
    color: #ff512f;
    font-size: 1.9em; /* un poco más grande */
    margin-bottom: 32px;
    position: relative;
    z-index: 1;
}

.form-control {
    border-radius: 10px;
    border: 1.8px solid #00c3ff;
    padding: 12px 14px;
    font-size: 1em;
    transition: border-color 0.2s, box-shadow 0.2s;
    width: 100%;
}

.form-control:focus {
    border-color: #ff512f;
    box-shadow: 0 0 0 3px #ff512f33;
    outline: none;
}

.btn-primary {
    width: 100%;
    background: linear-gradient(90deg, #ff512f 0%, #f09819 100%);
    border: none;
    border-radius: 10px;
    padding: 14px;
    font-weight: 700;
    font-size: 1.2em;
    letter-spacing: 1px;
    color: white;
    margin-top: 10px;
    box-shadow: 0 4px 12px #ff512f33;
    transition: background 0.3s, transform 0.2s;
}

.btn-primary:hover,
.btn-primary:focus {
    background: linear-gradient(90deg, #f09819 0%, #ff512f 100%);
    transform: translateY(-2px) scale(1.04);
    outline: none;
}

.text-center {
    margin-top: 22px;
    font-size: 1em;
    color: #555;
    position: relative;
}

.text-center a {
    color: #00c3ff;
    font-weight: 600;
    transition: color 0.2s;
    text-decoration: none;
}

.text-center a:hover {
    color: #ff512f;
    text-decoration: underline;
}

.alert {
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 8px;
    font-size: 0.95em;
    text-align: center;
}

/* Responsive para pantallas grandes */
@media (min-width: 768px) {
    .login-container {
        max-width: 600px;
        padding: 60px 50px;
    }
}

@media (min-width: 992px) {
    .login-container {
        max-width: 600px;
    }
}

    </style>
</head>
<body>

<div class="login-container">
    <div class="login-logo">
        <img src="<?php echo BASE_URL; ?>/views/images/logo.png" alt="Logo">
    </div>
    <h2>Iniciar sesión en su cuenta</h2>

    <?php
    if (isset($_GET['registered']) && $_GET['registered'] == 'true') {
        echo '<div class="alert alert-success" role="alert">Registro exitoso. Ahora puedes iniciar sesión.</div>';
    }
    if (isset($_GET['error'])) {
        $error = $_GET['error'];
        if ($error == 'empty_fields') {
            echo '<div class="alert alert-danger" role="alert">Por favor, complete todos los campos.</div>';
        } elseif ($error == 'invalid_credentials') {
            echo '<div class="alert alert-danger" role="alert">Credenciales inválidas. Por favor, intente de nuevo.</div>';
        }
    }
    ?>

    <form action="<?php echo BASE_URL; ?>/controllers/UserController.php" method="POST">
        <input type="hidden" name="action" value="login">

        <div class="mb-3">
            <label for="email">Correo electrónico</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="nombre@ejemplo.com" required>
        </div>

        <div class="mb-3">
            <label for="password">Contraseña</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Contraseña" required>
        </div>

        <button type="submit" class="btn btn-primary">Iniciar sesión</button>
    </form>

    <div class="text-center">
        ¿No tienes una cuenta?
        <a href="<?php echo BASE_URL; ?>/views/pages/register.php">Registrarse</a>
              <p>
        Volver al
        <a href="/amorticolombia/views/home.php" class="link-primary">Inicio</a>
      </p>
    </div>
</div>

<script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
