<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Registro de Usuario</title>
<link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
<style>
  body {
    cursor: url('/amorticolombia/views/images/cursor1.png') 0 0, auto;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #00c3ff 0%, #ffff1c 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  body:active,
  body:focus {
    cursor: url('/amorticolombia/views/images/cursor2.png') 0 0, auto;
  }

  .register-container {
    max-width: 600px;
    width: 100%;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
    padding: 48px 48px 40px 48px;
    position: relative;
    overflow: hidden;
  }

  .register-container::before {
    content: "";
    position: absolute;
    top: -60px;
    left: -60px;
    width: 160px;
    height: 160px;
    background: linear-gradient(135deg, #ff512f 0%, #f09819 100%);
    border-radius: 50%;
    opacity: 0.18;
    z-index: 0;
  }

  .register-logo {
    display: flex;
    justify-content: center;
    margin-bottom: 32px;
    position: relative;
    z-index: 1;
  }

  .register-logo img {
    max-width: 140px; /* Tamaño un poco más grande */
    height: auto;
    filter: drop-shadow(0 4px 12px rgba(0, 195, 255, 0.35));
    border-radius: 12px; /* Opcional: bordes redondeados */
    transition: transform 0.3s ease;
  }

  .register-logo img:hover {
    transform: scale(1.05);
  }

  h2.h3 {
    margin-bottom: 20px;
    text-align: center;
    color: #ff512f;
    font-weight: 800;
    font-size: 1.9em;
    letter-spacing: 1px;
    position: relative;
    z-index: 1;
  }

  h3.fs-6 {
    text-align: center;
    color: #555;
    font-weight: 400;
    margin-top: -12px;
    margin-bottom: 32px;
    position: relative;
    z-index: 1;
  }

  .form-label {
    font-weight: 600;
    color: #333;
    font-size: 1.1em;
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
    position: relative;
    font-size: 1em;
    color: #555;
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
</style>
</head>
<body>

  <div class="register-container">
    <div class="register-logo">
      <img src="../images/logo.png" alt="Logo AmortiColombia" />
    </div>

    <h2 class="h3">Crear Cuenta</h2>
    <h3 class="fs-6 fw-normal">Ingresa tus datos para registrarte</h3>

    <form action="\amorticolombia\controllers\UserController.php" method="POST" novalidate>
      <input type="hidden" name="action" value="register" />
      <div class="mb-3">
        <label for="first_name" class="form-label">Nombre <span class="text-danger">*</span></label>
        <input
          type="text"
          class="form-control"
          name="first_name"
          id="first_name"
          placeholder="Nombre"
          required
        />
      </div>
      <div class="mb-3">
        <label for="last_name" class="form-label">Apellido <span class="text-danger">*</span></label>
        <input
          type="text"
          class="form-control"
          name="last_name"
          id="last_name"
          placeholder="Apellido"
          required
        />
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input
          type="email"
          class="form-control"
          name="email"
          id="email"
          placeholder="nombre@ejemplo.com"
          required
        />
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
        <input type="password" class="form-control" name="password" id="password" required />
      </div>
      <div class="mb-3">
        <label for="role" class="form-label">Rol <span class="text-danger">*</span></label>
        <select class="form-select" name="role" id="role" required>
          <option value="">Selecciona un rol</option>
          <option value="1">Usuario</option>
          <option value="2">Administrador</option>
        </select>
      </div>
      <div class="form-check mb-4">
        <input
          class="form-check-input"
          type="checkbox"
          name="iAgree"
          id="iAgree"
          required
        />
        <label class="form-check-label text-secondary" for="iAgree">
          Acepto los
          <a href="#!" class="link-primary text-decoration-none">términos y condiciones</a>
        </label>
      </div>
      <button class="btn btn-primary btn-lg" type="submit">Registrarse</button>
    </form>

    <div class="text-center mt-4">
      <p>
        ¿Ya tienes una cuenta?
        <a href="login.php" class="link-primary">Iniciar sesión</a>
      </p>
      <p>
        Volver al
        <a href="/amorticolombia/views/home.php" class="link-primary">Inicio</a>
      </p>
    </div>
  </div>
</body>
</html>
