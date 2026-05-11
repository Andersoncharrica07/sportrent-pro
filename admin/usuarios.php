<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Gestión de Usuarios";


if(isset($_GET['delete_user'])) {
    $id = (int)$_GET['delete_user'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id = $id");
    header("Location: usuarios.php");
    exit();
}


if(isset($_POST['agregar_admin'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password']; 
    
    $check = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
    if(mysqli_num_rows($check) == 0) {
        mysqli_query($conexion, "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', 'admin')");
    }
    header("Location: usuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - SportRent Pro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <div class="action-bar">
                <div class="search-box">
                    <input type="text" placeholder="Buscar usuarios por nombre o correo...">
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="?action=add_admin" class="btn-primary" style="text-decoration:none; display:flex; align-items:center;">+ Nuevo Administrador</a>
                </div>
            </div>

            <!-- Formulario Agregar Admin -->
            <?php if(isset($_GET['action']) && $_GET['action'] == 'add_admin'): ?>
            <div id="addAdminForm" class="form-modal" style="display:block; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 25px; border: 1px solid var(--border-color);">
                <h3 style="margin-top:0;">Nuevo Administrador</h3>
                <form method="POST" action="usuarios.php">
                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;"><label style="display:block; margin-bottom:5px; font-weight:600;">Nombre Completo</label><input type="text" name="nombre" required style="width:100%; padding:10px; border:1px solid var(--border-color); border-radius:8px; font-family: 'Inter', sans-serif;"></div>
                        <div style="flex: 1;"><label style="display:block; margin-bottom:5px; font-weight:600;">Email</label><input type="email" name="email" required style="width:100%; padding:10px; border:1px solid var(--border-color); border-radius:8px; font-family: 'Inter', sans-serif;"></div>
                    </div>
                    <div style="margin-bottom:15px;"><label style="display:block; margin-bottom:5px; font-weight:600;">Contraseña</label><input type="password" name="password" required style="width:100%; padding:10px; border:1px solid var(--border-color); border-radius:8px; font-family: 'Inter', sans-serif;"></div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="usuarios.php" class="btn-outline" style="text-decoration:none;">Cancelar</a>
                        <button type="submit" name="agregar_admin" class="btn-primary">Guardar Administrador</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conexion, "SELECT * FROM usuarios ORDER BY id DESC");
                        while($u = mysqli_fetch_assoc($res)): 
                            $rol_class = ($u['rol'] == 'admin') ? 'status-alta' : 'status-media';
                        ?>
                        <tr>
                            <td class="strong"><?php echo $u['id']; ?></td>
                            <td class="strong"><?php echo htmlspecialchars($u['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><span class="<?php echo $rol_class; ?>"><?php echo strtoupper($u['rol']); ?></span></td>
                            <td>
                                <?php if($u['email'] != $_SESSION['email']): ?>
                                    <a href="usuarios.php?delete_user=<?php echo $u['id']; ?>" class="btn-icon-danger" style="text-decoration:none;" onclick="return confirm('¿Eliminar este usuario?');">🗑️ Eliminar</a>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:12px;">(Actual)</span>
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