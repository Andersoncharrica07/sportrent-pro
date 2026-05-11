<?php
session_start();
include('config/db.php');

$articulos = [
    ['Balón de Fútbol Profesional', 'Fútbol', 'Balón de alta calidad oficial', 45000, 20, 'N/A', 'Blanco/Negro'],
    ['Raqueta de Tenis Pro', 'Tenis', 'Raqueta ligera de fibra de carbono', 85000, 15, 'M', 'Gris'],
    ['Mancuernas Hexagonales 5kg', 'Gimnasio', 'Par de mancuernas de 5kg recubiertas', 30000, 30, 'N/A', 'Negro'],
    ['Bicicleta de Montaña', 'Ciclismo', 'Bicicleta todo terreno 21 velocidades', 150000, 5, 'L', 'Verde'],
    ['Tabla de Surf', 'Acuático', 'Tabla de surf profesional', 120000, 3, 'Única', 'Blanco/Azul'],
    ['Bate de Béisbol', 'Béisbol', 'Bate de aluminio profesional', 35000, 10, 'N/A', 'Plata'],
    ['Saco de Boxeo', 'Boxeo', 'Saco de boxeo de 30kg', 60000, 4, 'Única', 'Rojo'],
    ['Patines en Línea', 'Patinaje', 'Patines ajustables profesionales', 40000, 8, '40-42', 'Negro'],
    ['Esterilla de Yoga', 'Yoga', 'Esterilla antideslizante premium', 15000, 40, 'Única', 'Morado'],
    ['Rodilleras Protectoras', 'Protección', 'Rodilleras con gel para máximo impacto', 25000, 25, 'M', 'Negro']
];

foreach ($articulos as $a) {
    $nombre = $a[0];

    $res = mysqli_query($conexion, "SELECT id FROM articulos WHERE nombre = '$nombre'");
    if(mysqli_num_rows($res) == 0) {
        $query = "INSERT INTO articulos (nombre, categoria, descripcion, precio, stock, talla, color) VALUES ('{$a[0]}', '{$a[1]}', '{$a[2]}', {$a[3]}, {$a[4]}, '{$a[5]}', '{$a[6]}')";
        mysqli_query($conexion, $query);
    }
}

echo "<h2>¡10 artículos instalados correctamente en la base de datos!</h2>";
echo "<p>Vuelve al sistema: <a href='index.php'>Ir al Login</a></p>";
?>
