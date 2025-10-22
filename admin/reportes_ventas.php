<?php
// Protege la página con la sesión
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../public/login.html"); 
    exit();
}
// Ruta de conexión relativa al archivo
require_once "../includes/conexion.php"; 

// Lógica para OBTENER TODAS las ventas con el nombre del cliente
try {
    $stmt = $mbd->query("
        SELECT 
            v.ID_Venta, 
            c.Nombre_Cliente, 
            v.Fecha_Venta, 
            v.Total,
            v.Estado
        FROM Venta v
        INNER JOIN Cliente c ON v.ID_Cliente_FK = c.ID_Cliente
        ORDER BY v.Fecha_Venta DESC
    ");
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_db = "Error al cargar los reportes: " . $e->getMessage();
    $ventas = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .estado-pendiente { color: orange; font-weight: bold; }
        .estado-entregado { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Reportes de Ventas (HU5)</h2>
        <p><a href="panel.php" style="color: white;">← Volver al Panel</a> | <a href="../auth/logout.php" style="color: white;">Cerrar Sesión</a></p>
    </div>

    <div class="container">
        <h3>Listado de Pedidos Recientes</h3>
        <?php if (isset($error_db)): ?>
            <p style="color: red;"><?= $error_db ?></p>
        <?php elseif (empty($ventas)): ?>
            <p>Aún no se ha registrado ninguna venta. (Realice una prueba con Thunder Client o en el catálogo público).</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Venta</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td><?= $v['ID_Venta'] ?></td>
                            <td><?= htmlspecialchars($v['Nombre_Cliente']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['Fecha_Venta'])) ?></td>
                            <td>$<?= number_format($v['Total'], 2) ?></td>
                            <td><span class="<?= strtolower($v['Estado']) == 'pendiente' ? 'estado-pendiente' : 'estado-entregado' ?>"><?= htmlspecialchars($v['Estado']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>