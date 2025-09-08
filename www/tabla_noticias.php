<?php
require "db.php";

$sqlNoticias = "SELECT * FROM noticias ORDER BY fecha DESC";
$resNoticias = $conn->query($sqlNoticias);

if ($resNoticias->num_rows > 0) {
    while($noticia = $resNoticias->fetch_assoc()) {
        echo "<tr>
                <td>{$noticia['id']}</td>
                <td>{$noticia['titulo']}</td>
                <td>{$noticia['contenido']}</td>
                <td>{$noticia['fecha']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay noticias registradas</td></tr>";
}
?>
