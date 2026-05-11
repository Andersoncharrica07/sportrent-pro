<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'user') { header("Location: ../index.php"); exit(); }

$page_title = "Inventario de Equipos";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent - Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <h2 style="margin-top:0; color:var(--text-main);">Estado de Equipos Físicos</h2>
            <p style="color:var(--text-muted); margin-bottom: 30px;">Consulta la disponibilidad de cada equipo individual por su número de serie.</p>

            <div class="action-bar">
                <div class="search-box">
                    <input type="text" placeholder="Buscar por número de serie o equipo...">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Equipo</th>
                            <th>Nombre del Equipo</th>
                            <th>Tipo</th>
                            <th>Número de Serie</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conexion, "SELECT * FROM equipos");
                        while($f = mysqli_fetch_assoc($res)): 
                            $estado_class = 'status-disp';
                            if($f['estado'] == 'Alquilado') $estado_class = 'status-alq';
                            if($f['estado'] == 'Mantenimiento') $estado_class = 'status-mant';
                        ?>
                        <tr>
                            <td class="strong"><?php echo $f['id_equipo']; ?></td>
                            <td class="strong"><?php echo htmlspecialchars($f['nombre_equipo']); ?></td>
                            <td><?php echo htmlspecialchars($f['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($f['numero_serie']); ?></td>
                            <td><span class="status-pill <?php echo $estado_class; ?>"><?php echo $f['estado']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>