<?php 
session_start();
include("../config/db.php");
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'user') { header("Location: ../index.php"); exit(); }


if(isset($_POST['solicitar_alquiler'])) {
    $articulo_id = (int)$_POST['articulo_id'];
    $articulo_nombre = mysqli_real_escape_string($conexion, $_POST['articulo_nombre']);
    

    $res_stock = mysqli_query($conexion, "SELECT stock FROM articulos WHERE id = $articulo_id");
    if($row = mysqli_fetch_assoc($res_stock)) {
        if($row['stock'] > 0) {
            $user_id = (int)$_SESSION['id'];
            $user_name = mysqli_real_escape_string($conexion, $_SESSION['nombre']);
            $user_email = mysqli_real_escape_string($conexion, $_SESSION['email']);
            

            $check_cli = mysqli_query($conexion, "SELECT id FROM clientes WHERE id = $user_id");
            if(mysqli_num_rows($check_cli) == 0) {
                mysqli_query($conexion, "INSERT INTO clientes (id, nombre, email) VALUES ($user_id, '$user_name', '$user_email')");
            }
            

            $id_alquiler = 'ALQ' . date('Ymd') . rand(100,999);
            $titulo = "Alquiler automático: " . $articulo_nombre;
            $fecha = date('Y-m-d');
            
            $query_alq = "INSERT INTO alquileres (id_alquiler, titulo, cliente_id, prioridad, estado, fecha_creacion) 
                          VALUES ('$id_alquiler', '$titulo', $user_id, 'Media', 'En Curso', '$fecha')";
            mysqli_query($conexion, $query_alq);
            

            mysqli_query($conexion, "UPDATE articulos SET stock = stock - 1 WHERE id = $articulo_id");
            
            header("Location: articulos.php?success=1");
            exit();
        } else {
            header("Location: articulos.php?agotado=1");
            exit();
        }
    }
}

$page_title = "Catálogo de Artículos";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SportRent - Catálogo</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/sidebar.php"); ?>
    
    <div class="main-wrapper">
        <?php include("../includes/topbar.php"); ?>
        
        <div class="main-content">
            <h2 style="margin-top:0; color:var(--text-main);">Artículos Disponibles</h2>
            <p style="color:var(--text-muted); margin-bottom: 30px;">Explora nuestro catálogo de artículos deportivos para alquilar.</p>
            
            <?php if(isset($_GET['success'])): ?>
            <div style="background: var(--primary-bg); color: var(--primary-color); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                ✅ ¡Tu solicitud ha sido aprobada inmediatamente! El alquiler está en curso y el administrador ha sido notificado con la actualización del inventario.
            </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['agotado'])): ?>
            <div style="background: var(--danger-bg); color: var(--danger-color); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                ❌ Lo sentimos, el artículo solicitado se encuentra agotado por el momento.
            </div>
            <?php endif; ?>
            
            <div class="grid-cards">
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM articulos ORDER BY id DESC");
                while($item = mysqli_fetch_assoc($res)):

                    $img_src = "";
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
                            <span class="badge-stock">Disponible</span>
                        <?php else: ?>
                            <span class="badge-stock" style="background:var(--danger-bg); color:var(--danger-color);">Agotado</span>
                        <?php endif; ?>
                    </div>
                    <p class="item-cat"><?php echo htmlspecialchars($item['categoria']); ?></p>
                    <p class="item-desc"><?php echo htmlspecialchars($item['descripcion']); ?></p>
                    <p class="item-price">$<?php echo number_format($item['precio'], 0, ',', '.'); ?> <small style="font-size: 12px; color: #888; font-weight: normal;">/día</small></p>
                    
                    <div class="item-tags" style="margin-top: 15px;">
                        <?php if(!empty($item['talla'])): ?><span class="item-tag">Talla: <?php echo htmlspecialchars($item['talla']); ?></span><?php endif; ?>
                        <?php if(!empty($item['color'])): ?><span class="item-tag"><?php echo htmlspecialchars($item['color']); ?></span><?php endif; ?>
                    </div>
                    
                    <div class="item-actions">
                        <?php if($item['stock'] > 0): ?>
                        <form method="POST" action="articulos.php" style="width: 100%; margin: 0;">
                            <input type="hidden" name="articulo_id" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="articulo_nombre" value="<?php echo htmlspecialchars($item['nombre']); ?>">
                            <button type="submit" name="solicitar_alquiler" class="btn-primary" style="width: 100%; justify-content: center;">Solicitar Alquiler</button>
                        </form>
                        <?php else: ?>
                        <button class="btn-outline" style="width: 100%; justify-content: center; opacity: 0.5; cursor: not-allowed;" disabled>Agotado</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
        </div>
    </div>
</body>
</html>
