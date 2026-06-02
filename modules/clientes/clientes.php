<?php
// modules/clientes/clientes.php
// Página principal del módulo clientes (registro / búsqueda)

session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: ../../login.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Clientes - Tienda</title>
  <link rel="stylesheet" href="../../css/style.css" />
  <style>.actions{display:flex;gap:8px;margin-top:12px}</style>
</head>
<body>
  <main class="container">
    <h2>Clientes</h2>
    <div class="actions">
      <a class="btn" href="cliente_registrar.php">Registrar cliente</a>
      <a class="btn" href="cliente_buscar.php">Buscar cliente</a>
      <a href="../../dashboard.php" class="btn">Volver</a>
    </div>
  </main>
</body>
</html>
