<?php
// modules/productos/producto_buscar.php
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

$producto = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $term = trim($_POST['term']);
    // Buscar por id o por nombre
    if (is_numeric($term)) {
        $stmt = $mysqli->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->bind_param('i', $term);
    } else {
        $like = "%" . $mysqli->real_escape_string($term) . "%";
        $stmt = $mysqli->prepare("SELECT * FROM productos WHERE nombre_producto LIKE ?");
        $stmt->bind_param('s', $like);
    }
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: producto_buscar.php?deleted=1');
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Buscar Producto</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Buscar producto</h2>
    <?php if(!empty($_GET['deleted'])): ?><div style="color:#baf7c7">Producto eliminado.</div><?php endif; ?>
    <form method="post" style="margin-top:12px;">
      <label>Buscar por ID o nombre <input name="term" required></label>
      <button class="btn" type="submit">Buscar</button>
    </form>
    <?php if ($producto): ?>
      <section style="margin-top:12px;">
        <p>ID: <?php echo htmlspecialchars($producto['id_producto']); ?></p>
        <p>Nombre: <?php echo htmlspecialchars($producto['nombre_producto']); ?></p>
        <p>Tipo: <?php echo htmlspecialchars($producto['tipo']); ?></p>
        <p>Fecha creación: <?php echo htmlspecialchars($producto['fecha_creacion']); ?></p>
        <a class="btn" href="producto_editar.php?id=<?php echo urlencode($producto['id_producto']); ?>">Editar</a>
        <a class="btn" href="?delete=<?php echo urlencode($producto['id_producto']); ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
      </section>
    <?php endif; ?>
    <p><a href="productos.php">Volver</a></p>
  </main>
</body></html>
