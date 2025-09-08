<?php
session_start();
require "db.php";

if (!isset($_SESSION['usuario_id'])) {
    die("Debes iniciar sesión para agregar noticias.");
}

function normalize_date($raw) {
    $raw = trim($raw);
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) return $raw;
    try { $d = new DateTime($raw); return $d->format('Y-m-d'); }
    catch (Exception $e) { return false; }
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $fecha_raw = trim($_POST['fecha'] ?? '');

    if ($titulo === '' || $contenido === '' || $fecha_raw === '') {
        $error = "Todos los campos son obligatorios.";
    } else {
        $fecha = normalize_date($fecha_raw);
        if ($fecha === false) $error = "Formato de fecha no reconocido. Usa YYYY-MM-DD.";
        else {
            $year = intval(substr($fecha,0,4));
            if ($year < 1900 || $year > 2100) $error = "Año de la fecha fuera de rango (1900-2100).";
        }
    }

    $imagenNombre = null;
    if (!isset($error) && !empty($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['imagen'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $maxSize = 5*1024*1024;
            $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
            $mime = mime_content_type($f['tmp_name']);
            if ($f['size'] > $maxSize) $error = "Imagen demasiado grande (máx 5MB).";
            elseif (!in_array($mime,$allowed)) $error = "Formato de imagen no permitido.";
            else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $imagenNombre = time().'_'.bin2hex(random_bytes(6)).'.'.$ext;
                if (!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads',0755,true);
                if (!move_uploaded_file($f['tmp_name'], __DIR__.'/uploads/'.$imagenNombre))
                    $error = "Error subiendo la imagen.";
            }
        } else $error = "Error en la subida de la imagen.";
    }

    if (!isset($error)) {
        $user_id = intval($_SESSION['usuario_id']);
        if ($imagenNombre === null) {
            $stmt = $conn->prepare("INSERT INTO noticias (titulo, contenido, fecha, imagen, user_id) VALUES (?, ?, ?, NULL, ?)");
            $stmt->bind_param("sssi",$titulo,$contenido,$fecha,$user_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO noticias (titulo, contenido, fecha, imagen, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi",$titulo,$contenido,$fecha,$imagenNombre,$user_id);
        }

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error al insertar noticia: ".$stmt->error;
            if (!empty($imagenNombre) && file_exists(__DIR__.'/uploads/'.$imagenNombre)) @unlink(__DIR__.'/uploads/'.$imagenNombre);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Agregar Noticia</title></head>
<body>
<?php if ($error) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
<h2>Agregar Noticia Económica</h2>
<form method="POST" action="" enctype="multipart/form-data">
    Título:<br><input type="text" name="titulo" required value="<?php echo htmlspecialchars($titulo ?? ''); ?>"><br><br>
    Contenido:<br><textarea name="contenido" rows="5" required><?php echo htmlspecialchars($contenido ?? ''); ?></textarea><br><br>
    Fecha:<br><input type="date" name="fecha" required value="<?php echo htmlspecialchars($fecha_raw ?? ''); ?>"><br><br>
    Imagen (opcional):<br><input type="file" name="imagen" accept="image/*"><br><br>
    <input type="submit" value="Guardar">
    <a href="index.php"><button type="button">Cancelar</button></a>
</form>
</body>
</html>
