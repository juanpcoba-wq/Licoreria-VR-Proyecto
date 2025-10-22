<?php
// ==========================================================
// API REST: obtenerProductos.php (HU4 - READ Inventario)
// Devuelve una lista de todos los productos disponibles con su categoría.
// ==========================================================

// 1. Cabeceras RESTful (CORS y Content-Type)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");

// 2. Conexión a la base de datos
include_once '../../includes/conexion.php'; 

// 3. Verificar método HTTP (Debe ser GET)
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Use GET."]);
    exit;
}

try {
    // 4. Consulta SQL (JOIN para incluir el nombre de la categoría)
    $query = "
        SELECT 
            p.ID_Producto, 
            p.Nombre_Producto, 
            p.Precio, 
            p.Stock,
            c.Nombre_Categoria 
        FROM 
            Producto p
        INNER JOIN 
            Categoria c ON p.ID_Categoria_FK = c.ID_Categoria
        ORDER BY 
            p.ID_Producto DESC";
            
    $stmt = $mbd->prepare($query);
    $stmt->execute();
    
    $num = $stmt->rowCount();

    if($num > 0){
        // 5. Productos encontrados: Crear el array de respuesta
        $productos_arr = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            
            $producto_item = [
                "id" => $ID_Producto,
                "nombre" => $Nombre_Producto,
                "precio" => (float)$Precio, // Convertir a float para JSON
                "stock" => (int)$Stock,     // Convertir a int para JSON
                "categoria" => $Nombre_Categoria
            ];
            
            array_push($productos_arr, $producto_item);
        }

        // 6. Devolver respuesta exitosa
        http_response_code(200);
        echo json_encode([
            "exito" => true,
            "total" => $num,
            "datos" => $productos_arr
        ]);
        
    } else {
        // 7. No se encontraron productos
        http_response_code(200);
        echo json_encode([
            "exito" => true, 
            "mensaje" => "No se encontraron productos en el inventario.",
            "total" => 0,
            "datos" => []
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500); // Error interno del servidor
    echo json_encode([
        "exito" => false, 
        "mensaje" => "Error de base de datos.", 
        "detalle" => $e->getMessage()
    ]);
}
?>