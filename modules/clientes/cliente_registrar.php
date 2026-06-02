<?php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string(trim($_POST['cedula']));
    $nombre_completo = $mysqli->real_escape_string(trim($_POST['nombre_completo']));
    $talla = $mysqli->real_escape_string(trim($_POST['talla']));
    $direccion = $mysqli->real_escape_string(trim($_POST['direccion']));
    $celular = $mysqli->real_escape_string(trim($_POST['celular']));

    $stmt = $mysqli->prepare(
        "INSERT INTO clientes (cedula, nombre_completo, talla, direccion, celular) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('sssss', $cedula, $nombre_completo, $talla, $direccion, $celular);

    if ($stmt->execute()) {
        $msg = 'Cliente registrado correctamente.';
    } else {
        $error = 'Error: ' . $stmt->error;
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Registrar Cliente</title>
  <link rel="stylesheet" href="../../css/style.css" />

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
      max-width: 520px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-top: 14px;
    }

    label {
      display: flex;
      flex-direction: column;
      gap: 4px;
      font-size: 14px;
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
    <h2 style="text-align:center;">Registrar cliente</h2>

    <?php if (!empty($msg)): ?>
      <div style="color:#baf7c7; text-align:center; margin:10px 0;">
        <?php echo $msg; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div style="color:#ffbaba; text-align:center; margin:10px 0;">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <label>
        Cédula
        <input name="cedula" required>
      </label>

      <label>
        Nombre completo
        <input name="nombre_completo" required>
      </label>

      <label>
        Talla
        <input name="talla">
      </label>

      <label>
        Dirección
        <input name="direccion">
      </label>

      <label>
        Celular
        <input name="celular">
      </label>

      <button class="btn primary" type="submit">Guardar</button>
    </form>

    <div class="links">
      <a href="clientes.php">Volver</a>
    </div>
  </main>
</body>
</html>
