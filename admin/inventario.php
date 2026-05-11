<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Inventario";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent Pro - Inventario</title>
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
                    <input type="text" placeholder="Buscar artículos...">
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="articulos.php" class="btn-outline">Ver Tarjetas</a>
                    <a href="articulos.php?action=add" class="btn-primary" style="text-decoration:none; display:flex; align-items:center;">+ Agregar Artículo</a>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Artículo</th>
                            <th>Nombre del Artículo</th>
                            <th>Categoría</th>
                            <th>Talla / Color</th>
                            <th>Stock</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conexion, "SELECT * FROM articulos ORDER BY id DESC");
                        while($f = mysqli_fetch_assoc($res)): 
                            $stock_class = ($f['stock'] > 0) ? 'status-disp' : 'status-mant';
                            $stock_text = ($f['stock'] > 0) ? $f['stock'] . ' Disp.' : 'Agotado';
                        ?>
                        <tr>
                            <td class="strong"><?php echo $f['id']; ?></td>
                            <td class="strong"><?php echo htmlspecialchars($f['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($f['categoria']); ?></td>
                            <td><?php echo htmlspecialchars($f['talla'] . ' ' . $f['color']); ?></td>
                            <td><span class="status-pill <?php echo $stock_class; ?>"><?php echo $stock_text; ?></span></td>
                            <td>$<?php echo number_format($f['precio'], 0, ',', '.'); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="articulos.php?action=edit&id=<?php echo $f['id']; ?>">📝</a>
                                    <a href="articulos.php?delete=<?php echo $f['id']; ?>" class="danger" onclick="return confirm('¿Eliminar artículo?');">🗑️</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($res) == 0): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 20px;">No hay artículos registrados. Ve a "Agregar Artículo".</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>