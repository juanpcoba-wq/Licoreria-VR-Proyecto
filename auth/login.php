<?php
session_start();
// RUTA CORREGIDA: Accede a la conexión en la carpeta 'includes' (un nivel arriba)
require_once "../includes/conexion.php"; 

$error = null; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (!empty($username) && !empty($password)) {
        try {
            // Preparar consulta con PDO
            $stmt = $mbd->prepare("SELECT password FROM usuarios WHERE username = :username");
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $hash = $row["password"];
            
                if (password_verify($password, $hash)) {
                    // LOGIN EXITOSO: 
                    $_SESSION["usuario"] = $username; 
                    
                    // SOLUCIÓN FINAL AL ERROR 404: RUTA ABSOLUTA COMPLETA
                    // Esto funciona aunque el panel no se encuentre, pero prueba que la lógica de PHP se ejecutó.
                    header("Location: http://localhost/licoreria_vr/admin/panel.php");
                    exit;
                } else {
                    $error = "❌ Contraseña incorrecta.";
                }
            } else {
                $error = "❌ Usuario no encontrado.";
            }
        } catch (PDOException $e) {
            $error = "⚠️ Error de base de datos: " . $e->getMessage();
        }
    } else {
        $error = "⚠️ Debes ingresar usuario y contraseña.";
    }
}

// SI HAY UN ERROR, LO REDIRECCIONAMOS AL FORMULARIO
if ($error) {
    $_SESSION['login_error'] = $error;

    // Redireccionamos de vuelta al formulario (login.php)
    header("Location: ../public/login.php");
    exit;
}
?>