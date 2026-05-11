<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'user') { header("Location: ../index.php"); exit(); }

$page_title = "Mi Dashboard";
$user_id = $_SESSION['id'];

$res_alq = mysqli_query($conexion, "SELECT COUNT(*) as t FROM alquileres WHERE cliente_id = $user_id AND estado != 'Completado' AND estado != 'Cancelado'");
$tot_alq = mysqli_fetch_assoc($res_alq)['t'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent - Mi Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <h2 style="margin-top:0; color:var(--text-main);">Bienvenido a SportRent</h2>
            <p style="color:var(--text-muted); margin-bottom: 30px;">Aquí puedes ver tus alquileres y explorar nuestro catálogo.</p>
            
            <div class="kpi-cards">
                <div class="kpi-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <p class="kpi-title">Alquileres Activos</p>
                    <p class="kpi-value"><?php echo $tot_alq; ?></p>
                    <p class="kpi-sub">Equipos en tu poder</p>
                </div>
            </div>
            
            <div class="table-container">
                <h3>Mis Alquileres Recientes</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID Alquiler</th>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT * FROM alquileres WHERE cliente_id = $user_id ORDER BY fecha_creacion DESC LIMIT 5";
                        $res = mysqli_query($conexion, $query);
                        if(mysqli_num_rows($res) > 0) {
                            while($f = mysqli_fetch_assoc($res)): 
                                $estado_class = 'status-pend';
                                if($f['estado'] == 'En Curso') $estado_class = 'status-encurso';
                                if($f['estado'] == 'Completado') $estado_class = 'status-comp';
                                if($f['estado'] == 'Cancelado') $estado_class = 'status-canc';
                        ?>
                        <tr>
                            <td class="strong"><?php echo $f['id_alquiler']; ?></td>
                            <td><?php echo htmlspecialchars($f['titulo']); ?></td>
                            <td><span class="status-pill <?php echo $estado_class; ?>"><?php echo $f['estado']; ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($f['fecha_creacion'])); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='4'>No tienes alquileres registrados.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>