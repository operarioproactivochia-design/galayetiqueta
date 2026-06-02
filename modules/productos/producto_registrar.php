<?php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $mysqli->real_escape_string(trim($_POST['nombre_producto']));
    $tipo = $mysqli->real_escape_string(trim($_POST['tipo']));

    $stmt = $mysqli->prepare("INSERT INTO productos (nombre_producto, tipo) VALUES (?, ?)");
    $stmt->bind_param('ss', $nombre, $tipo);

    if ($stmt->execute()) {
        $msg = 'Producto registrado.';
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
  <title>Registrar Producto</title>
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

    input,
    select {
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
    <h2 style="text-align:center;">Registrar producto</h2>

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
        Nombre producto
        <input name="nombre_producto" required>
      </label>

      <label>
        Tipo
        <select name="tipo">
          <option value="venta">Venta</option>
          <option value="alquiler">Alquiler</option>
          <option value="confeccion">Confección</option>
        </select>
      </label>

      <button class="btn primary" type="submit">Guardar</button>
    </form>

    <div class="links">
      <a href="productos.php">Volver</a>
    </div>
  </main>
</body>
</html>