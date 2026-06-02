<?php
// dashboard.php
// Página principal para usuarios autenticados. Muestra enlaces a módulos.
session_start();
if (empty($_SESSION['user_cedula'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Dashboard - Tienda</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .grid { display:grid; grid-template-columns: repeat(2,1fr); gap:14px; margin-top:18px; }
    .card { background: rgba(255,255,255,0.03); padding:18px; border-radius:12px; }
    .card a { display:inline-block; margin-top:8px; }
  </style>
</head>
<body>
  <main class="container">
    <header>
      <h2>Hola, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?></h2>
      <p>Panel de control</p>
      <p><a href="logout.php">Cerrar sesión</a></p>
    </header>

    <section class="grid">
      <div class="card">
        <h3>Clientes</h3>
        <p>Registrar, buscar, editar o eliminar clientes.</p>
        <a class="btn" href="modules/clientes/clientes.php">Ir a Clientes</a>
      </div>

      <div class="card">
        <h3>Proveedores</h3>
        <p>Registrar, buscar, editar o eliminar proveedores.</p>
        <a class="btn" href="modules/proveedores/proveedores.php">Ir a Proveedores</a>
      </div>

      <div class="card">
        <h3>Stock / Productos</h3>
        <p>Registrar y buscar productos en stock.</p>
        <a class="btn" href="modules/productos/productos.php">Ir a Stock</a>
      </div>

      <div class="card">
        <h3>Ventas</h3>
        <p>Registrar y buscar ventas.</p>
        <a class="btn" href="modules/ventas/ventas.php">Ir a Ventas</a>
      </div>
    </section>
  </main>
</body>
</html>
