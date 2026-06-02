<?php
// modules/clientes/cliente_editar.php
// Editar datos de cliente basado en cédula (GET) y actualizar (POST)

session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['cedula'])) {
    $cedula = $mysqli->real_escape_string($_GET['cedula']);
    $stmt = $mysqli->prepare("SELECT * FROM clientes WHERE cedula = ?");
    $stmt->bind_param('s', $cedula);
    $stmt->execute();
    $cliente = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string($_POST['cedula']);
    $nombre_completo = $mysqli->real_escape_string($_POST['nombre_completo']);
    $talla = $mysqli->real_escape_string($_POST['talla']);
    $direccion = $mysqli->real_escape_string($_POST['direccion']);
    $celular = $mysqli->real_escape_string($_POST['celular']);

    $stmt = $mysqli->prepare("UPDATE clientes SET nombre_completo=?, talla=?, direccion=?, celular=? WHERE cedula=?");
    $stmt->bind_param('sssss', $nombre_completo, $talla, $direccion, $celular, $cedula);
    if ($stmt->execute()) {
        $msg = 'Cliente actualizado.';
    } else {
        $error = 'Error: ' . $stmt->error;
    }
    $stmt->close();
    // recargar datos actualizados
    header('Location: cliente_buscar.php?cedula=' . urlencode($cedula));
    exit;
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"/><title>Editar Cliente</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Editar cliente</h2>
    <?php if (!empty($cliente)): ?>
      <form method="post" style="display:flex;flex-direction:column;gap:8px;max-width:520px;">
        <label>Cédula <input name="cedula" readonly value="<?php echo htmlspecialchars($cliente['cedula']); ?>"></label>
        <label>Nombre completo <input name="nombre_completo" value="<?php echo htmlspecialchars($cliente['nombre_completo']); ?>"></label>
        <label>Talla <input name="talla" value="<?php echo htmlspecialchars($cliente['talla']); ?>"></label>
        <label>Dirección <input name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>"></label>
        <label>Celular <input name="celular" value="<?php echo htmlspecialchars($cliente['celular']); ?>"></label>
        <button class="btn primary" type="submit">Actualizar</button>
      </form>
    <?php else: ?>
      <p>No se encontró el cliente.</p>
    <?php endif; ?>
    <p><a href="cliente_buscar.php">Volver</a></p>
  </main>
</body>
</html>
