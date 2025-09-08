<?php
session_start();
require "db.php";

// --- Cargar indicadores con autor (username) ----------
$sqlIndicadores = "
    SELECT i.*, u.username AS autor
    FROM indicadores i
    LEFT JOIN usuarios u ON i.user_id = u.id
    ORDER BY i.fecha ASC
";
$resIndicadores = $conn->query($sqlIndicadores);
$indicadores = [];
$labels = [];
$valores = [];
$fechas = [];

if ($resIndicadores) {
    while ($r = $resIndicadores->fetch_assoc()) {
        if (!empty($r['fecha'])) {
            $r['fecha'] = substr($r['fecha'], 0, 10);
        }
        $indicadores[] = $r;
        $labels[] = $r['nombre'] ?? '';
        // asegurar valor numérico (null -> 0)
        $valores[] = is_numeric($r['valor']) ? (float)$r['valor'] : 0;
        $fechas[] = $r['fecha'] ?? '';
    }
} else {
    // opcional: registrar el error en un log simple para debugging
    error_log("Error SQL indicadores: " . $conn->error);
}

// --- Cargar noticias con autor (username) ----------
$sqlNoticias = "
    SELECT n.*, u.username AS autor
    FROM noticias n
    LEFT JOIN usuarios u ON n.user_id = u.id
    ORDER BY n.fecha DESC
";
$resNoticias = $conn->query($sqlNoticias);
$noticias = [];
if ($resNoticias) {
    while ($n = $resNoticias->fetch_assoc()) {
        if (!empty($n['fecha'])) $n['fecha'] = substr($n['fecha'], 0, 10);
        $noticias[] = $n;
    }
} else {
    error_log("Error SQL noticias: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Economía de Venezuela</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
      .modal-content{ background:#fff; padding:16px; border-radius:8px; max-width:520px; margin:40px auto; }
      #modalIndicador, #modalNoticia{ position:fixed; inset:0; display:none; align-items:center; justify-content:center; background:rgba(0,0,0,0.4); z-index:50; }
    </style>
</head>
<body>

<h1>Economía de Venezuela</h1>

<div style="text-align:center; margin-bottom:10px;">
    <?php if (isset($_SESSION['usuario'])): ?>
        <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> |
            <a href="logout.php">Cerrar sesión</a>
            <?php if (isset($_SESSION['rol'])): ?> | <strong><?php echo htmlspecialchars($_SESSION['rol']); ?></strong><?php endif; ?>
        </span>
    <?php else: ?>
        <a href="login.php">Iniciar sesión</a> | <a href="registrar.php">Registrarse</a>
    <?php endif; ?>
</div>

<p style="text-align:center; margin-bottom:20px;">Bienvenido a la web sobre indicadores económicos y noticias de Venezuela.</p>

<div style="text-align:center; margin-bottom:20px;">
    <?php if (isset($_SESSION['usuario'])): ?>
        <button onclick="document.getElementById('modalIndicador').style.display='flex'">Agregar Indicador</button>
        <button onclick="document.getElementById('modalNoticia').style.display='flex'">Agregar Noticia</button>
    <?php endif; ?>
    <button onclick="toggleGrafico()">Mostrar/Ocultar Gráfico</button>
</div>

<!-- Modal Indicador -->
<div id="modalIndicador">
  <div class="modal-content">
    <h3>Agregar Indicador</h3>
    <form method="POST" action="insertar_indicador.php">
      Nombre:<br><input type="text" name="nombre" required><br>
      Valor:<br><input type="number" step="0.01" name="valor" required><br>
      Fecha:<br><input type="date" name="fecha" required><br>
      <input type="submit" value="Guardar">
      <button type="button" onclick="document.getElementById('modalIndicador').style.display='none'">Cancelar</button>
    </form>
  </div>
</div>

<!-- Modal Noticia -->
<div id="modalNoticia">
  <div class="modal-content">
    <h3>Agregar Noticia</h3>
    <form method="POST" action="insertar_noticia.php" enctype="multipart/form-data">
      Título:<br><input type="text" name="titulo" required><br>
      Contenido:<br><textarea name="contenido" rows="5" required></textarea><br>
      Fecha:<br><input type="date" name="fecha" required><br>
      Imagen (opcional):<br><input type="file" name="imagen" accept="image/*"><br>
      <input type="submit" value="Guardar">
      <button type="button" onclick="document.getElementById('modalNoticia').style.display='none'">Cancelar</button>
    </form>
  </div>
</div>

<div class="contenedor-indicadores-grafico">
  <div class="indicadores-tabla">
    <h2>Indicadores Económicos</h2>
    <div class="tabla-scroll">
      <table>
        <thead>
          <tr><th>Nombre</th><th>Valor</th><th>Fecha</th><th>Publicado por</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php if (!empty($indicadores)): ?>
            <?php foreach ($indicadores as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nombre'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($row['valor'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($row['fecha'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($row['autor'] ?? '—'); ?></td>
                    <td>
                      <?php
                        $isAdmin = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
                        $isOwner = isset($_SESSION['usuario_id']) && intval($_SESSION['usuario_id']) === intval($row['user_id'] ?? 0);
                        if ($isAdmin || $isOwner) {
                            echo "<a href='editar_indicador.php?id=" . intval($row['id']) . "'><button>Editar</button></a> ";
                            echo "<a href='eliminar_indicador.php?id=" . intval($row['id']) . "' onclick=\"return confirm('¿Seguro que quieres eliminar este indicador?');\"><button>Eliminar</button></a>";
                        } else {
                            echo "—";
                        }
                      ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No hay indicadores registrados</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="grafico-container" id="graficoContainer" style="display:block;">
    <h2>Gráfico de Indicadores</h2>
    <div style="height:360px;">
      <canvas id="graficoIndicadores"></canvas>
    </div>
  </div>
</div>

<h2>Noticias Económicas</h2>

<?php if (!empty($noticias)): ?>
    <?php foreach ($noticias as $noticia): ?>
        <div class="noticia-card">
            <?php if (!empty($noticia['imagen']) && file_exists(__DIR__ . '/uploads/' . $noticia['imagen'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($noticia['imagen']); ?>" class="noticia-imagen" alt="Imagen noticia">
            <?php endif; ?>
            <div class="noticia-texto">
                <div class="noticia-title"><?php echo htmlspecialchars($noticia['titulo'] ?? ''); ?></div>
                <div class="noticia-date"><?php echo htmlspecialchars($noticia['fecha'] ?? ''); ?> — <small>Por: <?php echo htmlspecialchars($noticia['autor'] ?? '—'); ?></small></div>
                <div class="noticia-content"><?php echo nl2br(htmlspecialchars($noticia['contenido'] ?? '')); ?></div>
                <div style="margin-top:10px; text-align:right;">
                    <?php
                    $isAdminN = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
                    $isOwnerN = isset($_SESSION['usuario_id']) && intval($_SESSION['usuario_id']) === intval($noticia['user_id'] ?? 0);
                    if ($isAdminN || $isOwnerN) {
                        echo "<a href='editar_noticia.php?id=" . intval($noticia['id']) . "'><button>Editar</button></a> ";
                        echo "<a href='eliminar_noticia.php?id=" . intval($noticia['id']) . "' onclick=\"return confirm('¿Seguro que quieres eliminar esta noticia?');\"><button>Eliminar</button></a>";
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="color:red;">No hay noticias registradas</p>
<?php endif; ?>

<script>
window.onclick = function(e){
  if(e.target==document.getElementById('modalIndicador')) document.getElementById('modalIndicador').style.display='none';
  if(e.target==document.getElementById('modalNoticia')) document.getElementById('modalNoticia').style.display='none';
}

function toggleGrafico(){
  const container = document.getElementById('graficoContainer');
  container.style.display = (container.style.display === 'none') ? 'block' : 'none';
}

// Evitar error si no hay contexto o canvas
const canvas = document.getElementById('graficoIndicadores');
if (canvas && window.Chart) {
    const ctx = canvas.getContext('2d');
    const colores = <?php echo json_encode(array_map(function($v){
        if ($v < 50) return 'rgba(66,133,244,0.7)';
        if ($v < 100) return 'rgba(255,193,7,0.7)';
        return 'rgba(244,67,54,0.7)';
    }, $valores)); ?>;
    const etiquetas = <?php echo json_encode($labels); ?>;
    const fechas = <?php echo json_encode($fechas); ?>;
    const valoresDatos = <?php echo json_encode($valores); ?>;

    new Chart(ctx, {
        type:'bar',
        data:{
            labels: etiquetas,
            datasets:[{
                label:'Valor',
                data: valoresDatos,
                backgroundColor: colores,
                borderColor:'#111',
                borderWidth:1
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            layout:{ padding:{ top:20, bottom:70, left:10, right:10 } },
            animation:{ duration:800 },
            plugins:{
                legend:{ display:false },
                tooltip:{
                    enabled:true,
                    callbacks:{
                        label:function(context){
                            let i = context.dataIndex;
                            return "Nombre: " + context.chart.data.labels[i] + " — Valor: " + context.raw + " — Fecha: " + (fechas[i] || '');
                        }
                    }
                },
                datalabels:{
                    color:'#000',
                    anchor:'end',
                    align:'end',
                    font:{ weight:'bold', size:12, family:'Georgia, Times New Roman, serif' },
                    formatter: (value) => value
                }
            },
            scales:{
                x:{ ticks:{ autoSkip:true, maxRotation:45, minRotation:0, font:{ size:11, family:'Georgia, Times New Roman, serif' } }, grid:{ display:false } },
                y:{ beginAtZero:true, ticks:{ font:{ size:12, family:'Georgia, Times New Roman, serif' } }, grid:{ color:'rgba(0,0,0,0.05)' } }
            }
        },
        plugins:[ChartDataLabels]
    });
}
</script>

</body>
</html>
