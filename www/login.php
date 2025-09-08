<?php
session_start();
require __DIR__ . "/db.php";

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Todos los campos son obligatorios.";
    } else {
        // Seleccionamos la columna real 'contrasena'
        $stmt = $conn->prepare("SELECT id, username, contrasena, rol FROM usuarios WHERE username = ?");
        if (!$stmt) {
            $error = "Error en la base de datos: " . htmlspecialchars($conn->error);
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if (password_verify($password, $row['contrasena'])) {
                    $_SESSION['usuario'] = $row['username'];
                    $_SESSION['usuario_id'] = $row['id'];
                    $_SESSION['rol'] = $row['rol'] ?? 'usuario';
                    $stmt->close();
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Usuario o contraseña incorrectos.";
                }
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
            $stmt->close();
        }
    }
}

include __DIR__ . "/includes/header.php";
?>
<div class="card">
  <h2>Iniciar sesión</h2>

  <?php if ($error): ?>
    <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="form-row">
      <label>Usuario (username):</label>
      <input type="text" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <label>Contraseña:</label>
      <input type="password" name="password" required>
    </div>

    <div style="display:flex;gap:8px;align-items:center;">
      <button class="btn" type="submit">Entrar</button>
      <a class="btn-ghost small-link" href="registrar.php">¿No tienes cuenta? Regístrate</a>
    </div>
  </form>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
