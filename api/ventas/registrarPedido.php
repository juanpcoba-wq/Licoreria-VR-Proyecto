<?php
// ==========================================================
// API REST: registrarPedido.php (HU3 - Procesamiento de Pedidos)
// VERSION FINAL: Transaccional, Segura y con Gestión de Cliente
// ==========================================================

// 1. Configuración de API REST (CORS y Método)
// Permite que cualquier origen acceda (necesario para AJAX/Fetch)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Manejo de la solicitud OPTIONS (pre-flight check del navegador)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Verificar método HTTP (Debe ser POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Método no permitido
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Use POST."]);
    exit;
}

// Conexión a la base de datos
include_once '../../includes/conexion.php'; 

// 2. Obtener y decodificar los datos POST (espera un JSON)
$datos_json = file_get_contents('php://input');
$data = json_decode($datos_json, true);

// 3. Validación de datos de la estructura enviada por carrito.js
if (!isset($data['cliente']['nombre']) || !isset($data['productos']) || empty($data['productos'])) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(["exito" => false, "error" => "Datos de pedido incompletos o inválidos."]);
    exit;
}

$nombre_cliente = $data['cliente']['nombre'];
$lista_productos = $data['productos'];
$total_venta = 0;
$cliente_id = 0;

try {
    // 4. INICIAR TRANSACCIÓN (CRÍTICO: Garantiza la atomicidad)
    $mbd->beginTransaction();
    
    // 5. 🔒 Gestión del Cliente (Buscar o Insertar)
    // BUSCAR
    $stmt_cli = $mbd->prepare("SELECT ID_Cliente FROM Cliente WHERE Nombre_Cliente = :nombre");
    $stmt_cli->bindParam(':nombre', $nombre_cliente, PDO::PARAM_STR);
    $stmt_cli->execute();
    $cliente_id = $stmt_cli->fetchColumn();

    // INSERTAR si no existe
    if (!$cliente_id) {
        $stmt_ins_cli = $mbd->prepare("INSERT INTO Cliente (Nombre_Cliente) VALUES (:nombre)");
        $stmt_ins_cli->bindParam(':nombre', $nombre_cliente, PDO::PARAM_STR);
        $stmt_ins_cli->execute();
        $cliente_id = $mbd->lastInsertId();
    }
    
    // 6. PRE-VALIDACIÓN Y CÁLCULO DE TOTAL
    // Este loop verifica stock antes de insertar cualquier cosa.
    foreach ($lista_productos as $item) {
        $producto_id = $item['id_producto']; 
        
        // Se utiliza FOR UPDATE para bloquear la fila en la DB (prevención de race conditions)
        $stmt_prod = $mbd->prepare("SELECT Precio, Stock FROM Producto WHERE ID_Producto = :id FOR UPDATE"); 
        $stmt_prod->bindParam(':id', $producto_id, PDO::PARAM_INT);
        $stmt_prod->execute();
        $producto_db = $stmt_prod->fetch(PDO::FETCH_ASSOC);

        if (!$producto_db) {
            throw new Exception("Producto ID {$producto_id} no encontrado en inventario.");
        }

        if ($producto_db['Stock'] < $item['cantidad']) {
            throw new Exception("Stock insuficiente para Producto ID {$producto_id}. Solo hay {$producto_db['Stock']} disponibles.");
        }

        // El precio real se toma de la DB, no del JSON del cliente (Seguridad crucial)
        $total_venta += $producto_db['Precio'] * $item['cantidad']; 
    }

    // 7. Insertar la Cabecera de la Venta
    $stmt_venta = $mbd->prepare("INSERT INTO Venta (ID_Cliente_FK, Fecha_Venta, Total, Estado) VALUES (:cliente, NOW(), :total, 'COMPLETADA')");
    $stmt_venta->bindParam(':cliente', $cliente_id, PDO::PARAM_INT);
    $stmt_venta->bindParam(':total', $total_venta, PDO::PARAM_STR);
    $stmt_venta->execute();
    $id_venta = $mbd->lastInsertId();

    // 8. Insertar Detalle y Actualizar Stock
    $stmt_stock = $mbd->prepare("UPDATE Producto SET Stock = Stock - :cantidad WHERE ID_Producto = :id");
    $stmt_detalle = $mbd->prepare("INSERT INTO Detalle_Venta (ID_Venta_FK, ID_Producto_FK, Cantidad, Precio_Unitario, Subtotal) VALUES (:id_venta, :id_producto, :cantidad, :precio_unitario, :subtotal)");

    foreach ($lista_productos as $item) {
        $producto_id = $item['id_producto'];
        
        // Obtener el precio unitario del producto
        $stmt_prod = $mbd->prepare("SELECT Precio FROM Producto WHERE ID_Producto = :id");
        $stmt_prod->bindParam(':id', $producto_id, PDO::PARAM_INT);
        $stmt_prod->execute();
        $precio_unitario = $stmt_prod->fetchColumn(); 
        
        $subtotal_item = $precio_unitario * $item['cantidad'];

        // A. Insertar Detalle
        $stmt_detalle->bindParam(':id_venta', $id_venta, PDO::PARAM_INT);
        $stmt_detalle->bindParam(':id_producto', $producto_id, PDO::PARAM_INT);
        $stmt_detalle->bindParam(':cantidad', $item['cantidad'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':precio_unitario', $precio_unitario, PDO::PARAM_STR);
        $stmt_detalle->bindParam(':subtotal', $subtotal_item, PDO::PARAM_STR);
        $stmt_detalle->execute();

        // B. Actualizar Stock
        $stmt_stock->bindParam(':cantidad', $item['cantidad'], PDO::PARAM_INT);
        $stmt_stock->bindParam(':id', $producto_id, PDO::PARAM_INT);
        $stmt_stock->execute();
    }
    
    // 9. CONFIRMAR TRANSACCIÓN
    $mbd->commit();

    http_response_code(201); // Created
    echo json_encode([
        "exito" => true,
        "mensaje" => "Pedido registrado con éxito.", 
        "ID_Venta" => $id_venta, 
        "Total" => $total_venta
    ]);

} catch (Exception $e) {
    // 10. DESHACER TRANSACCIÓN en caso de cualquier error (PDO o Lógico)
    if ($mbd->inTransaction()) {
        $mbd->rollBack();
    }
    http_response_code(500); // Internal Server Error
    error_log("Error de Venta Transaccional: " . $e->getMessage());
    echo json_encode(["exito" => false, "error" => "Error interno al procesar el pedido.", "detalle" => $e->getMessage()]);
}
?>