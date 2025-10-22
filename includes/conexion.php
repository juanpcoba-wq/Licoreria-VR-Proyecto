<?php
// Conexión a la base de datos 'miweb'
$usuario = "root";
$contraseña = ""; // Contraseña de MySQL en XAMPP suele ser vacía
try {
    $mbd = new PDO('mysql:host=localhost;dbname=miweb', $usuario, $contraseña);
    $mbd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Habilita errores de PDO
} catch (PDOException $e) {
    // Si la conexión falla, se muestra el error
    die("Error de conexión: " . $e->getMessage() . "<br/>");
}
?>