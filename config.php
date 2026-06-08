<?php
// Configuración de conexión a MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "demeritos";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset a UTF-8
$conn->set_charset("utf8");
?>