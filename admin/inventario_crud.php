<?php
// Protege la página con la sesión
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../public/login.html"); 
    exit();
}
// Ruta de conexión relativa al archivo
require_once "../includes/conexion.php"; 

// Lógica para OBTENER TODOS los productos para la tabla
try {
    $stmt = $mbd->query("
        SELECT 
            p.ID_Producto, 
            p.Nombre_Producto, 
            p.Precio, 
            p.Stock,
            p.ID_Categoria_FK, /* Necesario para la edición */
            c.Nombre_Categoria 
        FROM Producto p
        INNER JOIN Categoria c ON p.ID_Categoria_FK = c.ID_Categoria
        ORDER BY p.ID_Producto DESC
    ");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener Categorías para el formulario (select)
    $stmt_cat = $mbd->query("SELECT ID_Categoria, Nombre_Categoria FROM Categoria");
    $categorias = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_db = "Error al cargar el inventario: " . $e->getMessage();
    $productos = [];
}

// Lógica para MANEJAR AGREGAR/ACTUALIZAR (POST)
$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre']) ) {
    $id = isset($_POST['id_producto']) ? $_POST['id_producto'] : null;
    $nombre = trim($_POST['nombre']);
    $precio = (float)trim($_POST['precio']);
    $stock = (int)trim($_POST['stock']);
    $categoria_id = (int)trim($_POST['categoria']);

    if ($id) {
        // ACTUALIZAR PRODUCTO
        $sql = "UPDATE Producto SET Nombre_Producto = :nombre, Precio = :precio, Stock = :stock, ID_Categoria_FK = :categoria WHERE ID_Producto = :id";
        $stmt_update = $mbd->prepare($sql);
        $stmt_update->bindParam(':id', $id, PDO::PARAM_INT);
        $action = "actualizado";
    } else {
        // AGREGAR NUEVO PRODUCTO
        $sql = "INSERT INTO Producto (Nombre_Producto, Precio, Stock, ID_Categoria_FK) VALUES (:nombre, :precio, :stock, :categoria)";
        $stmt_update = $mbd->prepare($sql);
        $action = "agregado";
    }
    
    try {
        $stmt_update->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt_update->bindParam(':precio', $precio, PDO::PARAM_STR); 
        $stmt_update->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt_update->bindParam(':categoria', $categoria_id, PDO::PARAM_INT);
        $stmt_update->execute();
        
        $mensaje = "✅ Producto $nombre $action con éxito.";
        // Recargar para ver los cambios y limpiar el POST
        header("Location: inventario_crud.php?msg=" . urlencode($mensaje));
        exit;

    } catch (PDOException $e) {
        $mensaje = "❌ Error al $action el producto: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Inventario - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        form input, form select, form button { padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; }
        form button { background-color: #28a745; color: white; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-edit { background-color: #ffc107; color: #333; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
        .msg-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Gestión de Inventario (HU4)</h2>
        <p><a href="panel.php" style="color: white;">← Volver al Panel</a> | <a href="../auth/logout.php" style="color: white;">Cerrar Sesión</a></p>
    </div>

    <div class="container">
        <?php 
        if (isset($_GET['msg'])): ?>
            <div class="msg-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <h3>Agregar/Editar Producto</h3>
        <form method="POST" action="inventario_crud.php">
            <input type="hidden" name="id_producto" id="id_producto">
            
            <input type="text" name="nombre" id="nombre" placeholder="Nombre del Producto" required>
            
            <select name="categoria" id="categoria" required>
                <option value="">Seleccione Categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['ID_Categoria'] ?>"><?= htmlspecialchars($cat['Nombre_Categoria']) ?></option>
                <?php endforeach; ?>
            </select>
            
            <input type="number" name="precio" id="precio" placeholder="Precio" step="0.01" required>
            <input type="number" name="stock" id="stock" placeholder="Stock" required>
            
            <button type="submit" id="btn_submit">Guardar Producto</button>
            <button type="button" onclick="resetForm()">Nuevo Producto</button>
        </form>

        <hr>

        <h3>Listado de Productos</h3>
        <?php if (isset($error_db)): ?>
            <p style="color: red;"><?= $error_db ?></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?= $p['ID_Producto'] ?></td>
                            <td><?= htmlspecialchars($p['Nombre_Producto']) ?></td>
                            <td><?= htmlspecialchars($p['Nombre_Categoria']) ?></td>
                            <td>$<?= number_format($p['Precio'], 2) ?></td>
                            <td><?= $p['Stock'] ?></td>
                            <td><button class="btn-edit" onclick='editProduct(<?= json_encode($p) ?>)'>Editar</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script>
        // Función para cargar los datos del producto en el formulario para editar
        function editProduct(product) {
            document.getElementById('id_producto').value = product.ID_Producto;
            document.getElementById('nombre').value = product.Nombre_Producto;
            // Asegúrate de que el select se seleccione con el ID_Categoria_FK
            document.getElementById('categoria').value = product.ID_Categoria_FK; 
            document.getElementById('precio').value = product.Precio;
            document.getElementById('stock').value = product.Stock;
            document.getElementById('btn_submit').textContent = 'Actualizar Producto';
        }

        // Función para limpiar el formulario y preparar para un nuevo producto
        function resetForm() {
            document.getElementById('id_producto').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('categoria').value = '';
            document.getElementById('precio').value = '';
            document.getElementById('stock').value = '';
            document.getElementById('btn_submit').textContent = 'Guardar Producto';
        }
    </script>
</body>
</html>