<?php
// modules/productos/producto_editar.php
session_start();
if (empty($_SESSION['user_cedula'])) { header('Location: ../../login.php'); exit; }
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $prod = $mysqli->query("SELECT * FROM productos WHERE id_producto = $id")->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_producto']);
    $nombre = $mysqli->real_escape_string($_POST['nombre_producto']);
    $tipo = $mysqli->real_escape_string($_POST['tipo']);
    $stmt = $mysqli->prepare("UPDATE productos SET nombre_producto=?, tipo=? WHERE id_producto=?");
    $stmt->bind_param('ssi', $nombre, $tipo, $id);
    $stmt->execute();
    header('Location: producto_buscar.php?id=' . $id);
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Editar Producto</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Editar producto</h2>
    <?php if (!empty($prod)): ?>
      <form method="post" style="display:flex;flex-direction:column;gap:8px;max-width:520px;">
        <label>ID <input name="id_producto" readonly value="<?php echo $prod['id_producto']; ?>"></label>
        <label>Nombre <input name="nombre_producto" value="<?php echo htmlspecialchars($prod['nombre_producto']); ?>"></label>
        <label>Tipo
          <select name="tipo">
            <option value="venta" <?php if($prod['tipo']=='venta') echo 'selected'; ?>>venta</option>
            <option value="alquiler" <?php if($prod['tipo']=='alquiler') echo 'selected'; ?>>alquiler</option>
            <option value="confeccion" <?php if($prod['tipo']=='confeccion') echo 'selected'; ?>>confeccion</option>
          </select>
        </label>
        <button class="btn primary" type="submit">Actualizar</button>
      </form>
    <?php else: ?>
      <p>No se encontró producto.</p>
    <?php endif; ?>
    <p><a href="producto_buscar.php">Volver</a></p>
  </main>
</body></html>
