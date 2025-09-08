<?php
$host = "veneconomiadocker-db";  // nombre del servicio DB en docker-compose
$user = "root";
$password = "rootpassword";
$database = "ven_economia";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
echo "✅ Conexión exitosa a MySQL desde Docker!";
?>
