<?php
// modules/proveedores/proveedor_editar.php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['cedula'])) {
    $ced = $mysqli->real_escape_string($_GET['cedula']);
    $prov = $mysqli->query("SELECT * FROM proveedores WHERE cedula = '$ced'")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string($_POST['cedula']);
    $nombre = $mysqli->real_escape_string($_POST['nombre']);
    $celular = $mysqli->real_escape_string($_POST['celular']);
    $stmt = $mysqli->prepare("UPDATE proveedores SET nombre_proveedor=?, celular=? WHERE cedula=?");
    $stmt->bind_param('sss', $nombre, $celular, $cedula);
    $stmt->execute();
    header('Location: proveedor_buscar.php?cedula=' . urlencode($cedula));
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Editar Proveedor</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Editar proveedor</h2>
    <?php if (!empty($prov)): ?>
      <form method="post" style="display:flex;flex-direction:column;gap:8px;max-width:520px;">
        <label>Cédula <input name="cedula" readonly value="<?php echo htmlspecialchars($prov['cedula']); ?>"></label>
        <label>Nombre <input name="nombre" value="<?php echo htmlspecialchars($prov['nombre_proveedor']); ?>"></label>
        <label>Celular <input name="celular" value="<?php echo htmlspecialchars($prov['celular']); ?>"></label>
        <button class="btn primary" type="submit">Actualizar</button>
      </form>
    <?php else: ?>
      <p>No se encontró proveedor.</p>
    <?php endif; ?>
    <p><a href="proveedor_buscar.php">Volver</a></p>
  </main>
</body></html>
