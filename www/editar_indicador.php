<?php
$page_title = "Editar Indicador - Economía de Venezuela";
session_start();
require "db.php";

if (!isset($_GET['id'])) {
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">ID no especificado.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}
$id = intval($_GET['id']);

// Obtener indicador
$stmt = $conn->prepare("SELECT * FROM indicadores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    $stmt->close();
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">Indicador no encontrado.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}
$indicador = $res->fetch_assoc();
$stmt->close();

// Permisos: autor o admin
$esAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
if (!isset($_SESSION['usuario_id']) || (intval($_SESSION['usuario_id']) !== intval($indicador['user_id'] ?? 0) && !$esAdmin)) {
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">No tienes permiso para editar este indicador.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}

$error = '';
$nombreVal = $indicador['nombre'] ?? '';
$valorVal = $indicador['valor'] ?? '';
$fechaVal = isset($indicador['fecha']) ? substr($indicador['fecha'],0,10) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $valor = trim($_POST['valor'] ?? '');
    $fecha_raw = trim($_POST['fecha'] ?? '');

    if ($nombre === '' || $valor === '' || $fecha_raw === '') {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($valor)) {
        $error = "El valor debe ser un número.";
    } else {
        $fecha = substr($fecha_raw, 0, 10);
        $year = intval(substr($fecha,0,4));
        if ($year < 1900 || $year > 2100) $error = "Fecha fuera de rango.";
    }

    if ($error === '') {
        $stmtUp = $conn->prepare("UPDATE indicadores SET nombre = ?, valor = ?, fecha = ? WHERE id = ?");
        if (!$stmtUp) $error = "Error en la base de datos: " . htmlspecialchars($conn->error);
        else {
            $stmtUp->bind_param("sdsi", $nombre, $valor, $fecha, $id);
            if ($stmtUp->execute()) {
                $stmtUp->close();
                header("Location: index.php");
                exit;
            } else {
                $error = "Error al actualizar: " . htmlspecialchars($stmtUp->error);
                $stmtUp->close();
            }
        }
    }

    // mantener valores en formulario
    $nombreVal = htmlspecialchars($nombre);
    $valorVal = htmlspecialchars($valor);
    $fechaVal = htmlspecialchars($fecha_raw);
}

include __DIR__ . "/includes/header.php";
?>
<div class="card">
  <h2>Editar Indicador</h2>
  <?php if ($error): ?><div class="msg-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" action="">
    <div class="form-row"><label>Nombre:</label><input type="text" name="nombre" required value="<?php echo $nombreVal; ?>"></div>
    <div class="form-row"><label>Valor:</label><input type="number" step="0.01" name="valor" required value="<?php echo $valorVal; ?>"></div>
    <div class="form-row"><label>Fecha:</label><input type="date" name="fecha" required value="<?php echo $fechaVal; ?>"></div>
    <div style="display:flex;gap:8px;"><button class="btn" type="submit">Actualizar</button><a class="btn-ghost" href="index.php">Cancelar</a></div>
  </form>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
