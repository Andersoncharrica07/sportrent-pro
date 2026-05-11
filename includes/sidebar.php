<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

if (!isset($_SESSION['rol'])) {
    header("Location: /sportrent1/index.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <svg viewBox="0 0 24 24">
                <path d="M6,4A2,2 0 0,0 4,6V8H2V16H4V18A2,2 0 0,0 6,20H8A2,2 0 0,0 10,18V16H14V18A2,2 0 0,0 16,20H18A2,2 0 0,0 20,18V16H22V8H20V6A2,2 0 0,0 18,4H16A2,2 0 0,0 14,6V8H10V6A2,2 0 0,0 8,4H6M6,6H8V18H6V6M16,6H18V18H16V6Z"/>
            </svg>
        </div>
        <div class="sidebar-brand-text">
            <h2>SportRent Pro</h2>
            <p>Gestión de Alquiler</p>
        </div>
    </div>

    <nav>
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <span style="font-size:18px">⊞</span> Dashboard
        </a>
        <?php if($_SESSION['rol'] == 'admin'): ?>
        <a href="inventario.php" class="<?php echo ($current_page == 'inventario.php') ? 'active' : ''; ?>">
            <span style="font-size:18px">📦</span> Inventario
        </a>
        <?php endif; ?>
        <a href="articulos.php" class="<?php echo ($current_page == 'articulos.php') ? 'active' : ''; ?>">
            <span style="font-size:18px">🛍️</span> Artículos
        </a>
        <a href="alquileres.php" class="<?php echo ($current_page == 'alquileres.php') ? 'active' : ''; ?>">
            <span style="font-size:18px">📋</span> Alquileres
        </a>
        
        <?php if($_SESSION['rol'] == 'admin'): ?>
            <a href="reportes.php" class="<?php echo ($current_page == 'reportes.php') ? 'active' : ''; ?>">
                <span style="font-size:18px">📊</span> Reportes
            </a>
            <a href="usuarios.php" class="<?php echo ($current_page == 'usuarios.php') ? 'active' : ''; ?>">
                <span style="font-size:18px">👥</span> Usuarios
            </a>
        <?php endif; ?>
    </nav>

    <a href="../logout.php" class="logout-btn">
        <span>↪️</span> Cerrar Sesión
    </a>
</div>