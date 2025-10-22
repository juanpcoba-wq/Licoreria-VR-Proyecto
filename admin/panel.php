<?php
// Protege el acceso al panel
session_start();
// La variable de sesión es 'username' según tu login.php, aunque el código de bienvenida usa 'usuario'.
// Usaremos 'username' para mayor compatibilidad con tu código actual.
if (!isset($_SESSION['username'])) { 
    // Redirige al login si no está autenticado
    header("Location: ../public/login.html"); 
    exit();
}

// Lógica de Bienvenida
$usuario = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - V&R Distribuidora</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .card h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .logout-btn { background: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <header class="header">
        <h1>Dashboard de Administración</h1>
        <div>
            <span>Bienvenido, **<?= $usuario ?>**</span>
            <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </header>

    <div class="card-grid">
        <div class="card">
            <h2>📦 Gestión de Inventario (HU4)</h2>
            <p>Registrar y actualizar productos, precios y stock.</p>
            <p><a href="inventario_crud.php">Ir a CRUD de Inventario</a></p>
        </div>

        <div class="card">
            <h2>📈 Reportes de Ventas (HU5)</h2>
            <p>Generar informes sobre pedidos y rendimiento del negocio.</p>
            <p><a href="reportes_ventas.php">Ir a Reporte de Ventas</a></p>
        </div>

        <div class="card">
            <h2>🔗 Test de Servicios SOA</h2>
            <p>Pruebe las APIs de negocio directamente.</p>
            <ul>
                <li><a href="../api/inventario/consultarProducto.php?id=1" target="_blank">Consultar Producto 1 (API Inventario)</a></li>
                <li>API Venta (Solo POST, use Thunder Client)</li>
            </ul>
        </div>
    </div>
</body>
</html>