<?php


$user_name = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Usuario';
$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : 'usuario@sportrent.com';
$initials = strtoupper(substr($user_name, 0, 1) . (strpos($user_name, ' ') !== false ? substr($user_name, strpos($user_name, ' ') + 1, 1) : 'U'));
?>
<div class="topbar">
    <div class="topbar-title">
        <h1><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
    </div>
    <div class="user-profile">
        <div class="user-info">
            <p class="name"><?php echo $user_name; ?></p>
            <p class="email"><?php echo $user_email; ?></p>
        </div>
        <div class="user-avatar">
            <?php echo $initials; ?>
        </div>
    </div>
</div>
