<?php
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

$page_title = "Artículos";


if(isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $cat = $_POST['categoria'];
    $desc = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $talla = $_POST['talla'];
    $color = $_POST['color'];
    
    $imagen_url = 'default.png';
    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $new_name = time() . '_' . rand(1000,9999) . '.' . $ext;
        if(move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/img/" . $new_name)) {
            $imagen_url = $new_name;
        }
    }
    
    $query = "INSERT INTO articulos (nombre, categoria, descripcion, precio, stock, talla, color, imagen_url) VALUES ('$nombre', '$cat', '$desc', '$precio', '$stock', '$talla', '$color', '$imagen_url')";
    mysqli_query($conexion, $query);
    header("Location: articulos.php");
    exit();
}

if(isset($_POST['editar'])) {
    $id = (int)$_POST['id'];
    $nombre = $_POST['nombre'];
    $cat = $_POST['categoria'];
    $desc = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $talla = $_POST['talla'];
    $color = $_POST['color'];
    
    $update_img = "";
    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $new_name = time() . '_' . rand(1000,9999) . '.' . $ext;
        if(move_uploaded_file($_FILES['imagen']['tmp_name'], "../assets/img/" . $new_name)) {
            $update_img = ", imagen_url='$new_name'";
        }
    }
    
    $query = "UPDATE articulos SET nombre='$nombre', categoria='$cat', descripcion='$desc', precio='$precio', stock='$stock', talla='$talla', color='$color' $update_img WHERE id=$id";
    mysqli_query($conexion, $query);
    header("Location: articulos.php");
    exit();
}

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conexion, "DELETE FROM articulos WHERE id=$id");
    header("Location: articulos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent Pro - Artículos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-modal {
            display: none; background: white; padding: 25px; border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 25px; border: 1px solid var(--border-color);
        }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-col { flex: 1; }
        .form-col label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: var(--text-main); }
        .form-col input, .form-col textarea { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-family: 'Inter', sans-serif; }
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
                    <a href="inventario.php" class="btn-outline">Vista Tabla</a>
                    <a href="?action=add" class="btn-primary" style="text-decoration:none; display:flex; align-items:center;">+ Agregar Artículo</a>
                </div>
            </div>

            <!-- Formulario Agregar -->
            <?php if(isset($_GET['action']) && $_GET['action'] == 'add'): ?>
            <div id="addForm" class="form-modal" style="display:block;">
                <h3 style="margin-top:0;">Nuevo Artículo</h3>
                <form method="POST" action="articulos.php" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-col"><label>Nombre</label><input type="text" name="nombre" required></div>
                        <div class="form-col"><label>Categoría</label><input type="text" name="categoria" required></div>
                    </div>
                    <div class="form-col" style="margin-bottom:15px;"><label>Descripción</label><textarea name="descripcion" rows="2"></textarea></div>
                    <div class="form-row">
                        <div class="form-col"><label>Precio ($)</label><input type="number" step="0.01" name="precio" required></div>
                        <div class="form-col"><label>Stock</label><input type="number" name="stock" required></div>
                        <div class="form-col"><label>Talla</label><input type="text" name="talla"></div>
                        <div class="form-col"><label>Color</label><input type="text" name="color"></div>
                    </div>
                    <div class="form-col" style="margin-bottom:15px;"><label>Imagen del artículo</label><input type="file" name="imagen" accept="image/*"></div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="articulos.php" class="btn-outline" style="text-decoration:none;">Cancelar</a>
                        <button type="submit" name="agregar" class="btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Formulario Editar -->
            <?php 
            if(isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])): 
                $id_edit = (int)$_GET['id'];
                $res_edit = mysqli_query($conexion, "SELECT * FROM articulos WHERE id=$id_edit");
                if($item_edit = mysqli_fetch_assoc($res_edit)):
            ?>
            <div id="editForm" class="form-modal" style="display:block;">
                <h3 style="margin-top:0;">Editar Artículo</h3>
                <form method="POST" action="articulos.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $item_edit['id']; ?>">
                    <div class="form-row">
                        <div class="form-col"><label>Nombre</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($item_edit['nombre']); ?>" required></div>
                        <div class="form-col"><label>Categoría</label><input type="text" name="categoria" value="<?php echo htmlspecialchars($item_edit['categoria']); ?>" required></div>
                    </div>
                    <div class="form-col" style="margin-bottom:15px;"><label>Descripción</label><textarea name="descripcion" rows="2"><?php echo htmlspecialchars($item_edit['descripcion']); ?></textarea></div>
                    <div class="form-row">
                        <div class="form-col"><label>Precio ($)</label><input type="number" step="0.01" name="precio" value="<?php echo $item_edit['precio']; ?>" required></div>
                        <div class="form-col"><label>Stock</label><input type="number" name="stock" value="<?php echo $item_edit['stock']; ?>" required></div>
                        <div class="form-col"><label>Talla</label><input type="text" name="talla" value="<?php echo htmlspecialchars($item_edit['talla']); ?>"></div>
                        <div class="form-col"><label>Color</label><input type="text" name="color" value="<?php echo htmlspecialchars($item_edit['color']); ?>"></div>
                    </div>
                    <div class="form-col" style="margin-bottom:15px;"><label>Cambiar Imagen (Opcional)</label><input type="file" name="imagen" accept="image/*"></div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="articulos.php" class="btn-outline" style="text-decoration:none;">Cancelar</a>
                        <button type="submit" name="editar" class="btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
            <?php 
                endif;
            endif; 
            ?>

            <!-- Grid de Tarjetas -->
            <div class="grid-cards">
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM articulos ORDER BY id DESC");
                while($item = mysqli_fetch_assoc($res)):

                    $img_src = "";
                    if (!empty($item['imagen_url']) && $item['imagen_url'] != 'default.png' && file_exists("../assets/img/" . $item['imagen_url'])) {
                        $img_src = "../assets/img/" . $item['imagen_url'];
                    } else {
                        $nom = strtolower($item['nombre']);
                        if(strpos($nom, 'casco') !== false) $img_src = "../assets/img/casco.png";
                        elseif(strpos($nom, 'guante') !== false) $img_src = "../assets/img/guantes.png";
                        elseif(strpos($nom, 'botella') !== false) $img_src = "../assets/img/botella.png";
                        elseif(strpos($nom, 'balón') !== false || strpos($nom, 'balon') !== false) $img_src = "../assets/img/balon.png";
                        elseif(strpos($nom, 'raqueta') !== false) $img_src = "../assets/img/raqueta.png";
                        elseif(strpos($nom, 'mancuerna') !== false) $img_src = "../assets/img/mancuernas.png";
                        elseif(strpos($nom, 'bicicleta') !== false) $img_src = "../assets/img/bicicleta.png";
                        elseif(strpos($nom, 'surf') !== false) $img_src = "../assets/img/surf.png";
                        elseif(strpos($nom, 'bate') !== false) $img_src = "../assets/img/bate.png";
                        elseif(strpos($nom, 'saco') !== false) $img_src = "../assets/img/saco.png";
                        elseif(strpos($nom, 'patín') !== false || strpos($nom, 'patin') !== false) $img_src = "../assets/img/patines.png";
                        elseif(strpos($nom, 'esterilla') !== false) $img_src = "../assets/img/esterilla.png";
                        elseif(strpos($nom, 'rodillera') !== false) $img_src = "../assets/img/rodilleras.png";
                    }
                ?>
                <div class="item-card">
                    <div class="item-img-placeholder" style="padding: 0; overflow: hidden; background: #fff;">
                        <?php if($img_src): ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <svg viewBox="0 0 24 24"><path d="M4,4H20A2,2 0 0,1 22,6V18A2,2 0 0,1 20,20H4A2,2 0 0,1 2,18V6A2,2 0 0,1 4,4M4,6V18H20V6H4M6,9H18V11H6V9M6,13H14V15H6V13Z"/></svg>
                        <?php endif; ?>
                    </div>
                    <div class="item-header">
                        <h3><?php echo htmlspecialchars($item['nombre']); ?></h3>
                        <?php if($item['stock'] > 0): ?>
                            <span class="badge-stock">En Stock</span>
                        <?php else: ?>
                            <span class="badge-stock" style="background:var(--danger-bg); color:var(--danger-color);">Agotado</span>
                        <?php endif; ?>
                    </div>
                    <p class="item-cat"><?php echo htmlspecialchars($item['categoria']); ?></p>
                    <p class="item-desc"><?php echo htmlspecialchars($item['descripcion']); ?></p>
                    <p class="item-price">$<?php echo number_format($item['precio'], 0, ',', '.'); ?></p>
                    <p class="item-meta">Stock: <?php echo $item['stock']; ?></p>
                    
                    <div class="item-tags">
                        <?php if(!empty($item['talla'])): ?><span class="item-tag">Talla: <?php echo htmlspecialchars($item['talla']); ?></span><?php endif; ?>
                        <?php if(!empty($item['color'])): ?><span class="item-tag"><?php echo htmlspecialchars($item['color']); ?></span><?php endif; ?>
                    </div>
                    
                    <div class="item-actions">
                        <a href="articulos.php?action=edit&id=<?php echo $item['id']; ?>" class="btn-outline" style="text-decoration:none;">📝 Editar</a>
                        <a href="articulos.php?delete=<?php echo $item['id']; ?>" class="btn-icon-danger" onclick="return confirm('¿Eliminar artículo?');">🗑️</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
        </div>
    </div>
</body>
</html>
