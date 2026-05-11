<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Alquileres";


if(isset($_POST['crear'])) {
    $id_alq = $_POST['id_alquiler'];
    $titulo = $_POST['titulo'];
    $cliente = $_POST['cliente'];
    $prioridad = $_POST['prioridad'];
    $fecha = date('Y-m-d');
    
    $query = "INSERT INTO alquileres (id_alquiler, titulo, cliente_id, prioridad, estado, fecha_creacion) 
              VALUES ('$id_alq', '$titulo', '$cliente', '$prioridad', 'En Curso', '$fecha')";
    mysqli_query($conexion, $query);
    header("Location: alquileres.php");
    exit();
}

if(isset($_GET['aceptar'])) {
    $id = $_GET['aceptar'];
    mysqli_query($conexion, "UPDATE alquileres SET estado='En Curso' WHERE id_alquiler='$id'");
    header("Location: alquileres.php");
    exit();
}

if(isset($_GET['rechazar'])) {
    $id = $_GET['rechazar'];
    mysqli_query($conexion, "UPDATE alquileres SET estado='Cancelado' WHERE id_alquiler='$id'");
    header("Location: alquileres.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent Pro - Alquileres</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-modal {
            display: none; background: white; padding: 25px; border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 25px; border: 1px solid var(--border-color);
        }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-col { flex: 1; }
        .form-col label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: var(--text-main); }
        .form-col input, .form-col select { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: 'Inter', sans-serif; }
    </style>
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <div class="action-bar">
                <div class="search-box">
                    <input type="text" placeholder="Buscar alquileres...">
                </div>
                <a href="?action=add" class="btn-primary" style="text-decoration:none; display:flex; align-items:center;">+ Crear Alquiler</a>
            </div>

            <!-- Formulario Crear Alquiler -->
            <?php if(isset($_GET['action']) && $_GET['action'] == 'add'): ?>
            <div id="addForm" class="form-modal" style="display:block;">
                <h3 style="margin-top:0;">Nuevo Ticket de Alquiler</h3>
                <form method="POST" action="alquileres.php">
                    <div class="form-row">
                        <div class="form-col"><label>ID Alquiler</label><input type="text" name="id_alquiler" placeholder="Ej: ALQ007" required></div>
                        <div class="form-col" style="flex: 2;"><label>Título / Descripción Breve</label><input type="text" name="titulo" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <label>Cliente</label>
                            <select name="cliente" required>
                                <?php 
                                $c_res = mysqli_query($conexion, "SELECT id, nombre FROM clientes");
                                while($c = mysqli_fetch_assoc($c_res)) echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="form-col">
                            <label>Prioridad</label>
                            <select name="prioridad" required>
                                <option value="Alta">Alta</option>
                                <option value="Media" selected>Media</option>
                                <option value="Baja">Baja</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="alquileres.php" class="btn-outline" style="text-decoration:none;">Cancelar</a>
                        <button type="submit" name="crear" class="btn-primary">Crear Ticket</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Alquiler</th>
                            <th>Título</th>
                            <th>Cliente</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT a.*, c.nombre as cliente_nombre 
                                  FROM alquileres a 
                                  LEFT JOIN clientes c ON a.cliente_id = c.id
                                  ORDER BY a.fecha_creacion DESC";
                        $res = mysqli_query($conexion, $query);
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
                            <td><?php echo htmlspecialchars($f['cliente_nombre']); ?></td>
                            <td><span class="<?php echo $prio_class; ?>"><?php echo $f['prioridad']; ?></span></td>
                            <td><span class="status-pill <?php echo $estado_class; ?>"><?php echo $f['estado']; ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($f['fecha_creacion'])); ?></td>
                            <td>
                                <?php if($f['estado'] == 'Pendiente'): ?>
                                    <div class="action-btns">
                                        <a href="alquileres.php?aceptar=<?php echo $f['id_alquiler']; ?>" style="color:#059669; border-color:#d1fae5; font-size:12px; background:#d1fae5; text-decoration:none; padding: 4px 8px; border-radius: 4px; font-weight: 600;">✔️ Aceptar</a>
                                        <a href="alquileres.php?rechazar=<?php echo $f['id_alquiler']; ?>" class="danger" style="color:#dc2626; border-color:#fee2e2; font-size:12px; background:#fee2e2; text-decoration:none; padding: 4px 8px; border-radius: 4px; font-weight: 600;">❌ Rechazar</a>
                                    </div>
                                <?php else: ?>
                                    <button class="btn-outline" style="padding: 4px 10px; font-size:12px;">👁️ Ver Detalle</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>