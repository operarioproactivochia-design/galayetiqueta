<?php
// modules/ventas/venta_editar.php
session_start();
if (empty($_SESSION['user_cedula'])) { header('Location: ../../login.php'); exit; }
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $venta = $mysqli->query("SELECT * FROM ventas WHERE id_venta = $id")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_venta']);
    $nombre = $mysqli->real_escape_string($_POST['nombre_cliente']);
    $celular = $mysqli->real_escape_string($_POST['celular']);
    $compra = $mysqli->real_escape_string($_POST['compra']);
    $valor = floatval($_POST['valor']);
    $stmt = $mysqli->prepare("UPDATE ventas SET nombre_cliente=?, celular=?, compra=?, valor=? WHERE id_venta=?");
    $stmt->bind_param('sssdi', $nombre, $celular, $compra, $valor, $id);
    $stmt->execute();
    header('Location: venta_buscar.php?id=' . $id);
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Editar Venta</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Editar venta</h2>
    <?php if (!empty($venta)): ?>
      <form method="post" style="display:flex;flex-direction:column;gap:8px;max-width:520px;">
        <label>ID <input name="id_venta" readonly value="<?php echo $venta['id_venta']; ?>"></label>
        <label>Nombre cliente <input name="nombre_cliente" value="<?php echo htmlspecialchars($venta['nombre_cliente']); ?>"></label>
        <label>Celular <input name="celular" value="<?php echo htmlspecialchars($venta['celular']); ?>"></label>
        <label>Compra <textarea name="compra"><?php echo htmlspecialchars($venta['compra']); ?></textarea></label>
        <label>Valor <input name="valor" type="number" step="0.01" value="<?php echo $venta['valor']; ?>"></label>
        <button class="btn primary" type="submit">Actualizar</button>
      </form>
    <?php else: ?>
      <p>No se encontró la venta.</p>
    <?php endif; ?>
    <p><a href="venta_buscar.php">Volver</a></p>
  </main>
</body></html>
