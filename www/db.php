<?php
$host = "db"; // nombre del servicio MySQL en docker-compose
$user = "root";
$password = "rootpassword"; 
$database = "ven_economia";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
