<?php
$page_title = "Editar Noticia - Economía de Venezuela";
session_start();
require "db.php";

if (!isset($_GET['id'])) {
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">ID no especificado.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}
$id = intval($_GET['id']);

// Cargar noticia
$stmt = $conn->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    $stmt->close();
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">Noticia no encontrada.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}
$noticia = $res->fetch_assoc();
$stmt->close();

// Permisos: autor o admin
$esAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
if (!isset($_SESSION['usuario_id']) || (intval($_SESSION['usuario_id']) !== intval($noticia['user_id'] ?? 0) && !$esAdmin)) {
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">No tienes permiso para editar esta noticia.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}

$error = '';
$tituloVal = $noticia['titulo'];
$contenidoVal = $noticia['contenido'];
$fechaVal = isset($noticia['fecha']) ? substr($noticia['fecha'],0,10) : '';
$imagenActual = $noticia['imagen'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $fecha_raw = trim($_POST['fecha'] ?? '');

    if ($titulo === '' || $contenido === '' || $fecha_raw === '') {
        $error = "Todos los campos son obligatorios.";
    } else {
        $fecha = substr($fecha_raw, 0, 10);
        $year = intval(substr($fecha,0,4));
        if ($year < 1900 || $year > 2100) $error = "Fecha fuera de rango.";
    }

    // Manejar nueva imagen (opcional)
    $nuevaImagen = $imagenActual;
    if (!isset($error) && !empty($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['imagen'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $maxSize = 5 * 1024 * 1024;
            $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
            $mime = mime_content_type($f['tmp_name']);
            if ($f['size'] > $maxSize) $error = "Imagen demasiado grande (máx 5MB).";
            elseif (!in_array($mime, $allowed)) $error = "Formato de imagen no permitido.";
            else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $nuevaImagen = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
                if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $nuevaImagen)) {
                    $error = "Error subiendo la imagen.";
                    $nuevaImagen = $imagenActual;
                } else {
                    // borrar anterior si existía
                    if (!empty($imagenActual) && file_exists(__DIR__ . '/uploads/' . $imagenActual)) {
                        @unlink(__DIR__ . '/uploads/' . $imagenActual);
                    }
                }
            }
        } else {
            $error = "Error en la subida de la imagen.";
        }
    }

    if ($error === '') {
        // Actualizar fila
        $stmtUp = $conn->prepare("UPDATE noticias SET titulo = ?, contenido = ?, fecha = ?, imagen = ? WHERE id = ?");
        if (!$stmtUp) $error = "Error en la base de datos: " . htmlspecialchars($conn->error);
        else {
            $stmtUp->bind_param("ssssi", $titulo, $contenido, $fecha, $nuevaImagen, $id);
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

    // mantener valores
    $tituloVal = htmlspecialchars($titulo);
    $contenidoVal = htmlspecialchars($contenido);
    $fechaVal = htmlspecialchars($fecha_raw);
    $imagenActual = $nuevaImagen;
}

include __DIR__ . "/includes/header.php";
?>
<div class="card">
  <h2>Editar Noticia</h2>
  <?php if ($error): ?><div class="msg-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

  <form method="post" action="" enctype="multipart/form-data">
    <div class="form-row"><label>Título:</label><input type="text" name="titulo" required value="<?php echo $tituloVal; ?>"></div>
    <div class="form-row"><label>Contenido:</label><textarea name="contenido" rows="6" required><?php echo $contenidoVal; ?></textarea></div>
    <div class="form-row"><label>Fecha:</label><input type="date" name="fecha" required value="<?php echo $fechaVal; ?>"></div>
    <div class="form-row"><label>Imagen (subir reemplaza la actual):</label><input type="file" name="imagen" accept="image/*"></div>
    <?php if (!empty($imagenActual) && file_exists(__DIR__ . '/uploads/' . $imagenActual)): ?>
      <div style="margin-bottom:10px;">Imagen actual: <img src="uploads/<?php echo htmlspecialchars($imagenActual); ?>" style="max-height:80px;"></div>
    <?php endif; ?>
    <div style="display:flex;gap:8px;"><button class="btn" type="submit">Actualizar</button><a class="btn-ghost" href="index.php">Cancelar</a></div>
  </form>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
