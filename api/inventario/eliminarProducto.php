<?php
// ==========================================================
// API REST: eliminarProducto.php (HU4 - DELETE Inventario)
// Recibe el ID del producto y lo elimina de la base de datos.
// ==========================================================

// 1. Cabeceras RESTful (CORS y Content-Type)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, OPTIONS"); // Incluir DELETE
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Manejo de la solicitud OPTIONS (pre-flight check)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 2. Conexión a la base de datos
include_once '../../includes/conexion.php'; 

// 3. Verificar método HTTP (Debe ser DELETE)
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405); // Método no permitido
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Use DELETE."]);
    exit;
}

// 4. Lectura y Decodificación de Datos JSON (DELETE usa php://input)
$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

// 5. Validación de Datos Requeridos (solo necesitamos el ID)
if (!isset($data['id']) || !is_numeric($data['id'])) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(["exito" => false, "mensaje" => "ID de producto inválido o no proporcionado."]);
    exit;
}

$id = (int)$data['id'];

try {
    // 6. 📝 Preparar la Consulta de Eliminación
    $query = "DELETE FROM Producto WHERE ID_Producto = :id";
              
    $stmt = $mbd->prepare($query);

    // 7. Bind de parámetros
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // 8. Ejecución
    $stmt->execute();
    $rows_affected = $stmt->rowCount(); // Obtener el número de filas eliminadas

    if ($rows_affected > 0) {
        http_response_code(200); // OK
        echo json_encode([
            "exito" => true,
            "mensaje" => "Producto ID {$id} eliminado con éxito."
        ]);
    } else {
        // El producto no existía
        http_response_code(404); // Not Found
        echo json_encode([
            "exito" => false,
            "mensaje" => "Producto ID {$id} no encontrado."
        ]);
    }

} catch (PDOException $e) {
    // Manejo de error de clave foránea (si el producto está en una venta)
    if ($e->getCode() === '23000') {
         http_response_code(409); // Conflict
         echo json_encode([
            "exito" => false, 
            "mensaje" => "No se puede eliminar el producto ID {$id} porque está asociado a una o más ventas."
        ]);
    } else {
        http_response_code(500); // Error interno del servidor
        echo json_encode([
            "exito" => false, 
            "mensaje" => "Error de base de datos.", 
            "detalle" => $e->getMessage()
        ]);
    }
}
?>