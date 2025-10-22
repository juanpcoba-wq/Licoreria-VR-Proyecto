<?php
$password_plana = 'admin123';
// Genera el hash seguro (bcrypt)
$hash_seguro = password_hash($password_plana, PASSWORD_DEFAULT);
echo "Contraseña Plana: " . $password_plana . "<br>";
echo "Hash Seguro (Copia ESTO): <strong>" . $hash_seguro . "</strong>";
?>