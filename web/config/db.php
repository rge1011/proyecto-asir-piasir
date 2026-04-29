<?php
$host = "db";
$db = "proyecto";
$user = "root";
$pass = "prueba123";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// CONEXION PRESTASHOP
$conn_ps = new mysqli("db", "root", "prueba123", "prestashop");

if ($conn_ps->connect_error) {
    die("Error PrestaShop: " . $conn_ps->connect_error);
}
?>
