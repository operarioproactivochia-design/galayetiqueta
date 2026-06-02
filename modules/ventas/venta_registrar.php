<?php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula_cliente = $mysqli->real_escape_string($_POST['cedula_cliente']);
    $nombre_cliente = $mysqli->real_escape_string($_POST['nombre_cliente']);
    $celular = $mysqli->real_escape_string($_POST['celular']);
    $compra = $mysqli->real_escape_string($_POST['compra']);
    $valor = floatval($_POST['valor']);

    $stmt = $mysqli->prepare(
        "INSERT INTO ventas (cedula_cliente, nombre_cliente, celular, compra, valor)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('ssssd', $cedula_cliente, $nombre_cliente, $celular, $compra, $valor);

    if ($stmt->execute()) {
        $msg = 'Venta registrada.';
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
  <title>Registrar Venta</title>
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
    textarea {
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ccc;
      resize: vertical;
    }

    textarea {
      min-height: 80px;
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
    <h2 style="text-align:center;">Registrar venta</h2>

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
        Cédula cliente
        <input name="cedula_cliente" required>
      </label>

      <label>
        Nombre cliente
        <input name="nombre_cliente" required>
      </label>

      <label>
        Celular
        <input name="celular">
      </label>

      <label>
        Compra (detalle)
        <textarea name="compra"></textarea>
      </label>

      <label>
        Valor
        <input name="valor" type="number" step="0.01">
      </label>

      <button class="btn primary" type="submit">Guardar</button>
    </form>

    <div class="links">
      <a href="ventas.php">Volver</a>
    </div>
  </main>
</body>
</html>