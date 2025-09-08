<?php
session_start();
require "db.php";

if(!isset($_GET['id'])) {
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
$row = $res->fetch_assoc();
$stmt->close();

// Permisos
$esAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
if (!isset($_SESSION['usuario_id']) || (intval($_SESSION['usuario_id']) !== intval($row['user_id'] ?? 0) && !$esAdmin)) {
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">No tienes permiso para eliminar este indicador.</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}

// Borrar
$stmtDel = $conn->prepare("DELETE FROM indicadores WHERE id = ?");
$stmtDel->bind_param("i", $id);
if ($stmtDel->execute()) {
    $stmtDel->close();
    header("Location: index.php");
    exit;
} else {
    $err = htmlspecialchars($stmtDel->error);
    $stmtDel->close();
    include __DIR__ . "/includes/header.php";
    echo '<div class="card"><div class="msg-error">Error al eliminar: ' . $err . '</div><a class="btn-ghost" href="index.php">Volver</a></div>';
    include __DIR__ . "/includes/footer.php";
    exit;
}
