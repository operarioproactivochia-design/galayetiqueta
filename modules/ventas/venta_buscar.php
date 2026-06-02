<?php
// modules/ventas/venta_buscar.php
session_start();
if (empty($_SESSION['user_cedula'])) { header('Location: ../../login.php'); exit; }
require_once '../../config.php';

$ventas = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $mysqli->real_escape_string($_POST['cedula']);
    $fecha = !empty($_POST['fecha']) ? $mysqli->real_escape_string($_POST['fecha']) : null;

    if ($fecha) {
        $stmt = $mysqli->prepare("SELECT * FROM ventas WHERE cedula_cliente = ? AND DATE(fecha_registro) = ?");
        $stmt->bind_param('ss', $cedula, $fecha);
    } else {
        $stmt = $mysqli->prepare("SELECT * FROM ventas WHERE cedula_cliente = ?");
        $stmt->bind_param('s', $cedula);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $ventas[] = $r;
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM ventas WHERE id_venta = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: venta_buscar.php?deleted=1');
    exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"/><title>Buscar Venta</title><link rel="stylesheet" href="../../css/style.css" /></head>
<body>
  <main class="container">
    <h2>Buscar venta</h2>
    <?php if(!empty($_GET['deleted'])) echo '<div style="color:#baf7c7">Venta eliminada.</div>'; ?>
    <form method="post" style="margin-top:12px;">
      <label>Cédula cliente <input name="cedula" required></label>
      <label>Fecha (opcional, YYYY-MM-DD) <input name="fecha" placeholder="2025-11-14"></label>
      <button class="btn" type="submit">Buscar</button>
    </form>

    <?php if(count($ventas)): ?>
      <h3>Resultados</h3>
      <?php foreach($ventas as $v): ?>
        <div style="background:rgba(255,255,255,0.02);padding:10px;margin-top:8px;border-radius:8px;">
          <p>ID: <?php echo $v['id_venta']; ?> - Fecha: <?php echo $v['fecha_registro']; ?></p>
          <p>Cliente: <?php echo htmlspecialchars($v['nombre_cliente']); ?> (<?php echo htmlspecialchars($v['cedula_cliente']); ?>)</p>
          <p>Compra: <?php echo htmlspecialchars($v['compra']); ?></p>
          <p>Valor: <?php echo $v['valor']; ?></p>
          <a class="btn" href="venta_editar.php?id=<?php echo $v['id_venta']; ?>">Editar</a>
          <a class="btn" href="?delete=<?php echo $v['id_venta']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <p><a href="ventas.php">Volver</a></p>
  </main>
</body></html>
