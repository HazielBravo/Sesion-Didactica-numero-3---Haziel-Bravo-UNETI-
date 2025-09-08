<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($page_title ?? 'Economía de Venezuela'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/css/estilos.css">
  <style>
    /* Pequeños estilos por si tu estilos.css no define las clases usadas */
    .card { background:#fff; padding:18px; border-radius:10px; max-width:760px; margin:20px auto; box-shadow:0 8px 20px rgba(0,0,0,0.06); }
    .container { padding:16px; }
    .form-row { margin-bottom:12px; }
    .btn { background:#1e88e5; color:#fff; border:none; padding:10px 14px; border-radius:6px; cursor:pointer; }
    .btn-ghost { background:transparent; border:1px solid #ccc; padding:8px 12px; border-radius:6px; }
    .msg-error { background:#ffebee; color:#b00020; border-left:4px solid #f44336; padding:10px 12px; margin-bottom:12px; border-radius:6px; }
    .msg-success { background:#e8f5e9; color:#2e7d32; border-left:4px solid #43a047; padding:10px 12px; margin-bottom:12px; border-radius:6px; }
    .small-link{ font-size:0.9rem; }
    label{ display:block; font-weight:600; margin-bottom:6px; }
    input[type="text"], input[type="email"], input[type="password"], input[type="date"], textarea{ width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; }
  </style>
</head>
<body>
  <header style="padding:12px 20px; border-bottom:1px solid rgba(0,0,0,0.04); background:#fafafa;">
    <div style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;">
      <div><a href="/index.php" style="text-decoration:none;color:#111;font-weight:700;">Economía de Venezuela</a></div>
      <div style="font-size:0.95rem;">
        <?php if (isset($_SESSION['usuario'])): ?>
          Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> | <a href="/logout.php">Cerrar sesión</a>
        <?php else: ?>
          <a href="/login.php">Iniciar sesión</a> | <a href="/registrar.php">Registrarse</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="container">
