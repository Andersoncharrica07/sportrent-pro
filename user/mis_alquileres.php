<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'user') { header("Location: ../index.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    <div class="main-content">
        <div class="card">
            <h2>📋 Mis Alquileres Recientes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Artículo</th>
                        <th>Fecha Inicio</th>
                        <th>Estado</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Balón de Fútbol Pro</td>
                        <td>2026-04-27</td>
                        <td><span style="color: orange;">Pendiente</span></td>
                        <td>$15,000</td>
                    </tr>
                    </tbody>
            </table>
        </div>
    </div>
</body>
</html>