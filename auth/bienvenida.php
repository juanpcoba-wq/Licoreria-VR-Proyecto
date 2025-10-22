<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../public/login.html"); // Redirige al login si no hay sesión
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
</head>
<body>
    <h1>🎉 Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?>!</h1>
    <p>Has iniciado sesión con éxito.</p>
    <p>Este será tu **Panel de Administrador** (o la página principal de la Licorería).</p>
    <p>Ahora puedes <a href="logout.php">Cerrar Sesión</a></p>
    
    <h2>Interfaces de Servicios (APIs)</h2>
    <p>Aquí se integrarán las funcionalidades de tu proyecto:</p>
    <ul>
        <li><a href="../api/inventario/consultarProducto.php?id=1" target="_blank">Consultar Producto (API Inventario)</a></li>
        <li>Registrar Pedido (API Ventas)</li>
    </ul>

</body>
</html>