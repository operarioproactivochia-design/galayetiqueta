<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string(trim($_POST['cedula']));
    $nombre = $mysqli->real_escape_string(trim($_POST['nombre']));
    $password = $_POST['password'];
    $area = $mysqli->real_escape_string(trim($_POST['area']));

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO usuarios (cedula, nombre, password, area) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die('Error en prepare: ' . $mysqli->error);
    }

    $stmt->bind_param('ssss', $cedula, $nombre, $password_hash, $area);

    if ($stmt->execute()) {
        header('Location: login.php?msg=registered');
        exit;
    } else {
        $error = 'Error al registrar: ' . $stmt->error;
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Registro - Tienda</title>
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
    <h2 style="text-align:center;">Registro de usuario</h2>

    <?php if (!empty($error)): ?>
      <div style="color:#ffbaba; margin:12px 0; text-align:center;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <label>
        Cédula (usuario)
        <input required name="cedula" />
      </label>

      <label>
        Nombre completo
        <input required name="nombre" />
      </label>

      <label>
        Contraseña
        <input type="password" required name="password" />
      </label>

      <label>
        Área
        <input name="area" />
      </label>

      <button type="submit" class="btn primary">Registrar</button>
    </form>

    <div class="links">
      <a href="index.html">Volver</a> |
      <a href="login.php">Iniciar sesión</a>
    </div>
  </main>
</body>
</html>
