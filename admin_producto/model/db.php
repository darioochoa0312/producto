<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "admin_producto";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>