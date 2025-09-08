<?php
session_start();
require __DIR__ . "/db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $nombre === '' || $correo === '' || $password === '') {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo no tiene un formato válido.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ? OR correo = ?");
        if (!$stmt) {
            $error = "Error en la base de datos: " . htmlspecialchars($conn->error);
        } else {
            $stmt->bind_param("ss", $username, $correo);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "El nombre de usuario o correo ya están en uso.";
                $stmt->close();
            } else {
                $stmt->close();
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Inserta usando la columna real 'contrasena'
                $stmt2 = $conn->prepare("INSERT INTO usuarios (username, nombre, correo, contrasena, rol) VALUES (?, ?, ?, ?, 'usuario')");
                if (!$stmt2) {
                    $error = "Error en la base de datos: " . htmlspecialchars($conn->error);
                } else {
                    $stmt2->bind_param("ssss", $username, $nombre, $correo, $password_hash);
                    if ($stmt2->execute()) {
                        $_SESSION['usuario'] = $username;
                        $_SESSION['usuario_id'] = $conn->insert_id;
                        $_SESSION['rol'] = 'usuario';
                        $stmt2->close();
                        header("Location: index.php");
                        exit;
                    } else {
                        $error = "Error al registrar: " . htmlspecialchars($stmt2->error);
                        $stmt2->close();
                    }
                }
            }
        }
    }
}

include __DIR__ . "/includes/header.php";
?>
<div class="card">
  <h2>Registro</h2>

  <?php if ($error): ?>
    <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="form-row">
      <label>Nombre completo:</label>
      <input type="text" name="nombre" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <label>Correo electrónico:</label>
      <input type="email" name="correo" required value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <label>Usuario (username):</label>
      <input type="text" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <label>Contraseña:</label>
      <input type="password" name="password" required>
    </div>

    <div style="display:flex;gap:8px;align-items:center;">
      <button class="btn" type="submit">Registrar</button>
      <a class="btn-ghost small-link" href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
  </form>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
