<?php
// ==========================================================
// API REST: crearProducto.php (HU4 - CREATE Inventario)
// Recibe un JSON y crea un nuevo registro en la tabla Producto.
// ==========================================================

// 1. Cabeceras RESTful (CORS y Content-Type)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Conexión a la base de datos
include_once '../../includes/conexion.php'; 

// 3. Verificar método HTTP (Debe ser POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Método no permitido
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Use POST."]);
    exit;
}

// 4. Lectura y Decodificación de Datos JSON
$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

// 5. Validación de Datos Requeridos
if (!isset($data['nombre']) || !isset($data['precio']) || !isset($data['stock']) || !isset($data['id_categoria']) || empty($data['nombre'])) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(["exito" => false, "mensaje" => "Datos incompletos o inválidos. Nombre, Precio, Stock e ID de Categoría son requeridos."]);
    exit;
}

// Extracción de variables
$nombre = $data['nombre'];
$precio = $data['precio'];
$stock = $data['stock'];
$id_categoria = $data['id_categoria'];

try {
    // 6. 📝 Preparar la Consulta de Inserción
    $query = "INSERT INTO Producto 
              (Nombre_Producto, Precio, Stock, ID_Categoria_FK) 
              VALUES 
              (:nombre, :precio, :stock, :id_categoria)";
              
    $stmt = $mbd->prepare($query);

    // 7. Bind de parámetros (Usando bindParam para seguridad PDO)
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':precio', $precio, PDO::PARAM_STR); // Precio como STR o FLOAT
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);

    // 8. Ejecución
    if ($stmt->execute()) {
        http_response_code(201); // Creado
        echo json_encode([
            "exito" => true,
            "mensaje" => "Producto '{$nombre}' creado con éxito.",
            "id_producto" => $mbd->lastInsertId()
        ]);
    } else {
        throw new Exception("Fallo al ejecutar la inserción en la base de datos.");
    }

} catch (Exception $e) {
    http_response_code(500); // Error interno del servidor
    echo json_encode([
        "exito" => false, 
        "mensaje" => "Error al crear el producto.", 
        "detalle" => $e->getMessage()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "exito" => false, 
        "mensaje" => "Error de base de datos (PDO).", 
        "detalle" => $e->getMessage()
    ]);
}
?>