<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Dashboard";


$res_art = mysqli_query($conexion, "SELECT COUNT(*) as t FROM articulos");
$tot_art = mysqli_fetch_assoc($res_art)['t'];

$res_eq = mysqli_query($conexion, "SELECT COUNT(*) as t FROM equipos");
$tot_eq = mysqli_fetch_assoc($res_eq)['t'];

$res_alq = mysqli_query($conexion, "SELECT COUNT(*) as t FROM alquileres WHERE estado != 'Completado' AND estado != 'Cancelado'");
$tot_alq = mysqli_fetch_assoc($res_alq)['t'];

$res_pend = mysqli_query($conexion, "SELECT COUNT(*) as t FROM alquileres WHERE estado = 'Pendiente'");
$tot_pend = mysqli_fetch_assoc($res_pend)['t'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent Pro - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <h2 style="margin-top:0; color:var(--text-main);">Bienvenido al Panel de Control</h2>
            <p style="color:var(--text-muted); margin-bottom: 30px;">Aquí tienes un resumen rápido del estado del sistema.</p>
            
            <?php if($tot_pend > 0): ?>
            <div style="background: var(--warning-bg, #fef3c7); color: var(--warning-color, #92400e); padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #f59e0b;">
                🔔 <strong>Notificación:</strong> Tienes <?php echo $tot_pend; ?> nueva(s) solicitud(es) de alquiler pendiente(s) por revisar.
                <a href="alquileres.php" style="color: #92400e; font-weight: bold; text-decoration: underline; margin-left: 10px;">Ver tickets</a>
            </div>
            <?php endif; ?>
            
            <div class="kpi-cards">
                <div class="kpi-card" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                    <p class="kpi-title">Modelos de Artículos</p>
                    <p class="kpi-value"><?php echo $tot_art; ?></p>
                    <p class="kpi-sub">En catálogo general</p>
                </div>
                <div class="kpi-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <p class="kpi-title">Equipos Físicos</p>
                    <p class="kpi-value"><?php echo $tot_eq; ?></p>
                    <p class="kpi-sub">Inventariados con serial</p>
                </div>
                <div class="kpi-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <p class="kpi-title">Tickets Pendientes</p>
                    <p class="kpi-value"><?php echo $tot_alq; ?></p>
                    <p class="kpi-sub">Alquileres en curso</p>
                </div>
            </div>
            
            <div class="table-container">
                <h3>Acciones Rápidas</h3>
                <div style="display:flex; gap:15px; margin-top: 15px;">
                    <a href="alquileres.php" class="btn-primary">Nuevos Alquileres</a>
                    <a href="inventario.php" class="btn-outline">Gestionar Inventario</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>