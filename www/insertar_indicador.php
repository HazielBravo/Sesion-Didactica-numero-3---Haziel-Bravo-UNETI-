<?php
session_start();
require "db.php"; // espera que db.php defina $conn

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    die("Debes iniciar sesión para agregar indicadores.");
}

// Normalizar fecha simple
function normalize_date_simple($raw) {
    $raw = trim($raw);
    if ($raw === '') return false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) return $raw;
    try {
        $d = new DateTime($raw);
        return $d->format('Y-m-d');
    } catch (Exception $e) {
        return false;
    }
}

$error = '';
$nombreVal = $_POST['nombre'] ?? '';
$valorVal = $_POST['valor'] ?? '';
$fechaVal = $_POST['fecha'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $valor = trim($_POST['valor'] ?? '');
    $fecha_raw = trim($_POST['fecha'] ?? '');

    if ($nombre === '' || $valor === '' || $fecha_raw === '') {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($valor)) {
        $error = "El valor debe ser un número.";
    } else {
        $fecha = normalize_date_simple($fecha_raw);
        if ($fecha === false) {
            $error = "Formato de fecha no reconocido. Usa YYYY-MM-DD.";
        } else {
            $year = intval(substr($fecha,0,4));
            if ($year < 1900 || $year > 2100) $error = "Año de la fecha fuera de rango (1900-2100).";
        }
    }

    if ($error === '') {
        $user_id = intval($_SESSION['usuario_id']);
        $stmt = $conn->prepare("INSERT INTO indicadores (nombre, valor, fecha, user_id) VALUES (?, ?, ?, ?)");
        if (!$stmt) die("Error en la base de datos: " . $conn->error);
        $stmt->bind_param("sdsi", $nombre, $valor, $fecha, $user_id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        } else {
            $error = "Error al insertar indicador: " . htmlspecialchars($stmt->error);
            $stmt->close();
        }
    }

    $nombreVal = htmlspecialchars($nombre);
    $valorVal = htmlspecialchars($valor);
    $fechaVal = htmlspecialchars($fecha_raw);
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Agregar Indicador</title></head>
<body>
<?php if ($error) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
<h2>Agregar Indicador Económico</h2>
<form method="POST" action="">
    Nombre:<br><input type="text" name="nombre" required value="<?php echo $nombreVal; ?>"><br><br>
    Valor:<br><input type="number" step="0.01" name="valor" required value="<?php echo $valorVal; ?>"><br><br>
    Fecha:<br><input type="date" name="fecha" required value="<?php echo $fechaVal; ?>"><br><br>
    <input type="submit" value="Guardar">
    <a href="index.php"><button type="button">Cancelar</button></a>
</form>
</body>
</html>
