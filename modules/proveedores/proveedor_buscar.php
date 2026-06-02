<?php
// modules/proveedores/proveedor_buscar.php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

$prov = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['cedula'])) {
    $cedula = $mysqli->real_escape_string(trim($_POST['cedula']));
    $stmt = $mysqli->prepare("SELECT * FROM proveedores WHERE cedula = ?");
    $stmt->bind_param('s', $cedula);
    $stmt->execute();
    $prov = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['delete'])) {
    $del = $mysqli->real_escape_string($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM proveedores WHERE cedula = ?");
    $stmt->bind_param('s', $del);
    $stmt->execute();
    header('Location: proveedor_buscar.php?deleted=1');
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Buscar Proveedor</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Buscar proveedor</h2>
    <?php if (!empty($_GET['deleted'])): ?><div style="color:#baf7c7">Proveedor eliminado.</div><?php endif; ?>
    <form method="post" style="margin-top:12px;">
      <label>Cédula <input name="cedula" required></label>
      <button class="btn" type="submit">Buscar</button>
    </form>
    <?php if ($prov): ?>
      <section style="margin-top:12px;">
        <p>Cédula: <?php echo htmlspecialchars($prov['cedula']); ?></p>
        <p>Nombre: <?php echo htmlspecialchars($prov['nombre_proveedor']); ?></p>
        <p>Celular: <?php echo htmlspecialchars($prov['celular']); ?></p>
        <a class="btn" href="proveedor_editar.php?cedula=<?php echo urlencode($prov['cedula']); ?>">Editar</a>
        <a class="btn" href="?delete=<?php echo urlencode($prov['cedula']); ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
      </section>
    <?php endif; ?>
    <p><a href="proveedores.php">Volver</a></p>
  </main>
</body></html>
