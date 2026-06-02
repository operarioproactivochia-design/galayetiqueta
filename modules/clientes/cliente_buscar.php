<?php
// modules/clientes/cliente_buscar.php
// Buscar cliente por cédula y permitir editar / eliminar.

session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
require_once '../../config.php';

$cliente = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['cedula'])) {
    $cedula = $mysqli->real_escape_string(trim($_POST['cedula']));
    $stmt = $mysqli->prepare("SELECT * FROM clientes WHERE cedula = ?");
    $stmt->bind_param('s', $cedula);
    $stmt->execute();
    $res = $stmt->get_result();
    $cliente = $res->fetch_assoc();
    $stmt->close();
}

// Procesar eliminación si se pide
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['delete'])) {
    $delced = $mysqli->real_escape_string($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM clientes WHERE cedula = ?");
    $stmt->bind_param('s', $delced);
    $stmt->execute();
    header('Location: cliente_buscar.php?deleted=1');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"/><title>Buscar Cliente</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Buscar cliente</h2>
    <?php if (!empty($_GET['deleted'])): ?><div style="color:#baf7c7">Cliente eliminado.</div><?php endif; ?>
    <form method="post" style="margin-top:12px;">
      <label>Ingrese cédula <input name="cedula" required></label>
      <button class="btn" type="submit">Buscar</button>
    </form>

    <?php if ($cliente): ?>
      <section style="margin-top:16px;">
        <h3>Datos del cliente</h3>
        <p>Cédula: <?php echo htmlspecialchars($cliente['cedula']); ?></p>
        <p>Nombre: <?php echo htmlspecialchars($cliente['nombre_completo']); ?></p>
        <p>Talla: <?php echo htmlspecialchars($cliente['talla']); ?></p>
        <p>Dirección: <?php echo htmlspecialchars($cliente['direccion']); ?></p>
        <p>Celular: <?php echo htmlspecialchars($cliente['celular']); ?></p>

        <a class="btn" href="cliente_editar.php?cedula=<?php echo urlencode($cliente['cedula']); ?>">Editar</a>
        <a class="btn" href="?delete=<?php echo urlencode($cliente['cedula']); ?>" onclick="return confirm('Eliminar cliente?')">Eliminar</a>
      </section>
    <?php endif; ?>
    <p><a href="clientes.php">Volver</a></p>
  </main>
</body>
</html>
