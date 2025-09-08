<?php
require "db.php";

$sql = "SELECT * FROM indicadores ORDER BY fecha DESC";
$result = $conn->query($sql);

$labels = [];
$valores = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $labels[] = $row['nombre'];
        $valores[] = $row['valor'];
    }
}

echo json_encode(['labels' => $labels, 'valores' => $valores]);
?>
