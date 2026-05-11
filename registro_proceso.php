<?php
session_start();
include('config/db.php');

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    

    $check = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
    if(mysqli_num_rows($check) > 0) {
        header("Location: registro.php?error=1");
        exit();
    }
    

    $query = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', 'user')";
    if(mysqli_query($conexion, $query)) {
        header("Location: registro.php?success=1");
    } else {
        header("Location: registro.php?error=1");
    }
}
?>
