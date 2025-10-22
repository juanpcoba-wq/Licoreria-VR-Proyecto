<?php
// ==========================================================
// API REST: actualizarProducto.php (HU4 - UPDATE Inventario)
// Recibe un JSON (incluyendo el ID) y actualiza el registro en la tabla Producto.
// ==========================================================

// 1. Cabeceras RESTful (CORS y Content-Type)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS"); // Incluir PUT
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Manejo de la solicitud OPTIONS (pre-flight check)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 2. Conexión a la base de datos
include_once '../../includes/conexion.php'; 

// 3. Verificar método HTTP (Debe ser PUT)
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405); // Método no permitido
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Use PUT."]);
    exit;
}

// 4. Lectura y Decodificación de Datos JSON (PUT usa php://input)
$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

// 5. Validación de Datos Requeridos
if (!isset($data['id']) || !isset($data['nombre']) || !isset($data['precio']) || !isset($data['stock']) || !isset($data['id_categoria']) || empty($data['nombre'])) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(["exito" => false, "mensaje" => "Datos incompletos o inválidos. ID, Nombre, Precio, Stock e ID de Categoría son requeridos."]);
    exit;
}

// Extracción de variables
$id = $data['id'];
$nombre = $data['nombre'];
$precio = $data['precio'];
$stock = $data['stock'];
$id_categoria = $data['id_categoria'];

try {
    // 6. 📝 Preparar la Consulta de Actualización
    $query = "UPDATE Producto 
              SET 
                Nombre_Producto = :nombre, 
                Precio = :precio, 
                Stock = :stock, 
                ID_Categoria_FK = :id_categoria
              WHERE 
                ID_Producto = :id";
              
    $stmt = $mbd->prepare($query);

    // 7. Bind de parámetros (Usando bindParam para seguridad PDO)
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT); // ID del producto a actualizar

    // 8. Ejecución
    $stmt->execute();
    $rows_affected = $stmt->rowCount(); // Obtener el número de filas afectadas

    if ($rows_affected > 0) {
        http_response_code(200); // OK
        echo json_encode([
            "exito" => true,
            "mensaje" => "Producto ID {$id} actualizado con éxito."
        ]);
    } else {
        // Puede ser que el producto no exista o que los datos no hayan cambiado
        http_response_code(200); // Aún así, la operación fue válida
        echo json_encode([
            "exito" => false,
            "mensaje" => "Producto ID {$id} no encontrado o no se realizaron cambios."
        ]);
    }

} catch (Exception $e) {
    http_response_code(500); // Error interno del servidor
    echo json_encode([
        "exito" => false, 
        "mensaje" => "Error al actualizar el producto.", 
        "detalle" => $e->getMessage()
    ]);
}
?>