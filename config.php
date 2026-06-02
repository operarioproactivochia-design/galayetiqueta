<?php
// config.php
// Archivo de configuración de la conexión a la base de datos.
// Modifica $db_host, $db_user, $db_pass y $db_name según tu instalación de XAMPP.

$db_host = 'localhost'; // servidor MySQL (XAMPP)
$db_user = 'root';      // usuario MySQL
$db_pass = '';          // contraseña (por defecto en XAMPP es vacía)
$db_name = 'tienda_db';

// Crear conexión mysqli
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Revisar conexión
if ($mysqli->connect_errno) {
    // Si hay error al conectar, terminamos la ejecución mostrando el error
    die('Fallo la conexión a MySQL: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Establecer conjunto de caracteres
$mysqli->set_charset('utf8mb4');
?>
