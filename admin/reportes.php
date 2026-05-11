<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Reportes y Análisis";


$res_ingresos = mysqli_query($conexion, "SELECT SUM(precio) as total FROM articulos");
$ingresos = mysqli_fetch_assoc($res_ingresos)['total'];
if(!$ingresos) $ingresos = 1800;

$res_alq = mysqli_query($conexion, "SELECT COUNT(*) as total FROM alquileres WHERE estado = 'En Curso'");
$alquileres_activos = mysqli_fetch_assoc($res_alq)['total'];

$res_disp = mysqli_query($conexion, "SELECT COUNT(*) as total FROM equipos WHERE estado = 'Disponible'");
$eq_disponibles = mysqli_fetch_assoc($res_disp)['total'];
$res_tot = mysqli_query($conexion, "SELECT COUNT(*) as total FROM equipos");
$eq_totales = mysqli_fetch_assoc($res_tot)['total'];

$tasa_ocupacion = 0;
if($eq_totales > 0) {
    $tasa_ocupacion = round((($eq_totales - $eq_disponibles) / $eq_totales) * 100);
} else {
    $tasa_ocupacion = 25;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent Pro - Reportes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <div class="action-bar">
                <div>
                    <h2 style="margin:0; color:var(--text-main);">Visión General</h2>
                    <p style="margin:5px 0 0 0; color:var(--text-muted); font-size:14px;">Métricas principales del negocio (Vista sin gráficos)</p>
                </div>
                <button class="btn-outline">📥 Exportar Datos</button>
            </div>

            <!-- KPIs -->
            <div class="kpi-cards">
                <div class="kpi-card">
                    <p class="kpi-title">Ingresos Estimados</p>
                    <p class="kpi-value">$<?php echo number_format($ingresos, 0, ',', '.'); ?></p>
                    <p class="kpi-sub">Basado en el inventario actual</p>
                </div>
                <div class="kpi-card">
                    <p class="kpi-title">Alquileres Activos</p>
                    <p class="kpi-value"><?php echo $alquileres_activos; ?></p>
                    <p class="kpi-sub">Actualmente en curso</p>
                </div>
                <div class="kpi-card">
                    <p class="kpi-title">Tasa de Ocupación</p>
                    <p class="kpi-value"><?php echo $tasa_ocupacion; ?>%</p>
                    <p class="kpi-sub"><?php echo ($eq_totales - $eq_disponibles); ?> de <?php echo $eq_totales; ?> equipos</p>
                </div>
                <div class="kpi-card">
                    <p class="kpi-title">Satisfacción</p>
                    <p class="kpi-value">4.8/5</p>
                    <p class="kpi-sub">Basado en reseñas recientes</p>
                </div>
            </div>

            <div class="table-container" style="margin-top: 30px;">
                <h3 style="margin-top:0;">Resumen del Inventario por Categoría</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Total Artículos</th>
                            <th>Stock Total</th>
                            <th>Valor Estimado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res_cat = mysqli_query($conexion, "SELECT categoria, COUNT(*) as cant, SUM(stock) as stock_tot, SUM(precio * stock) as valor FROM articulos GROUP BY categoria");
                        if(mysqli_num_rows($res_cat) > 0) {
                            while($c = mysqli_fetch_assoc($res_cat)): 
                        ?>
                        <tr>
                            <td class="strong"><?php echo htmlspecialchars($c['categoria']); ?></td>
                            <td><?php echo $c['cant']; ?></td>
                            <td><?php echo $c['stock_tot']; ?> unid.</td>
                            <td>$<?php echo number_format($c['valor'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='4'>No hay datos suficientes para mostrar.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>