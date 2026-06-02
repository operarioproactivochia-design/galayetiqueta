<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string(trim($_POST['cedula']));
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT cedula, nombre, password FROM usuarios WHERE cedula = ?");
    $stmt->bind_param('s', $cedula);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_cedula'] = $user['cedula'];
            $_SESSION['user_nombre'] = $user['nombre'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Contraseña incorrecta.';
        }
    } else {
        $error = 'Usuario no encontrado.';
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Iniciar sesión - Tienda</title>
  <link rel="stylesheet" href="css/style.css" />

  <!-- Estilos SOLO visuales -->
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      width: 100%;
      max-width: 420px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    label {
      display: flex;
      flex-direction: column;
      font-size: 14px;
      gap: 4px;
    }

    input {
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      margin-top: 10px;
    }

    .links {
      margin-top: 14px;
      text-align: center;
    }
  </style>
</head>

<body>
  <main class="container">
    <h2 style="text-align:center;">Iniciar sesión</h2>

    <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'registered'): ?>
      <div style="color:#baf7c7; margin:8px 0; text-align:center;">
        Registro exitoso. Ahora inicia sesión.
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div style="color:#ffbaba; margin:12px 0; text-align:center;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <label>
        Cédula
        <input required name="cedula" />
      </label>

      <label>
        Contraseña
        <input type="password" required name="password" />
      </label>

      <button type="submit" class="btn primary">Entrar</button>
    </form>

    <div class="links">
      <a href="index.html">Volver</a> |
      <a href="register.php">Registrarse</a>
    </div>
  </main>
</body>
</html>