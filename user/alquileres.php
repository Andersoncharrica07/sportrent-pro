<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'user') { header("Location: ../index.php"); exit(); }

$page_title = "Mis Alquileres";
$user_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent - Mis Alquileres</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <div class="action-bar">
                <div class="search-box">
                    <input type="text" placeholder="Buscar en mis tickets...">
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Alquiler</th>
                            <th>Título</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha Creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT * FROM alquileres WHERE cliente_id = $user_id ORDER BY fecha_creacion DESC";
                        $res = mysqli_query($conexion, $query);
                        if(mysqli_num_rows($res) > 0) {
                            while($f = mysqli_fetch_assoc($res)): 
                                $estado_class = 'status-pend';
                                if($f['estado'] == 'En Curso') $estado_class = 'status-encurso';
                                if($f['estado'] == 'Completado') $estado_class = 'status-comp';
                                if($f['estado'] == 'Cancelado') $estado_class = 'status-canc';

                                $prio_class = 'status-media';
                                if($f['prioridad'] == 'Alta') $prio_class = 'status-alta';
                                if($f['prioridad'] == 'Baja') $prio_class = 'status-baja';
                        ?>
                        <tr>
                            <td class="strong"><?php echo $f['id_alquiler']; ?></td>
                            <td><?php echo htmlspecialchars($f['titulo']); ?></td>
                            <td><span class="<?php echo $prio_class; ?>"><?php echo $f['prioridad']; ?></span></td>
                            <td><span class="status-pill <?php echo $estado_class; ?>"><?php echo $f['estado']; ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($f['fecha_creacion'])); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='5'>No tienes tickets de alquiler registrados.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
