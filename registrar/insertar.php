<?php
$usuario = $_POST['username'];
$passw = $_POST['password'];
$email = $_POST['email'];
$cargo =$_POST['acepto'];

$token = bin2hex(random_bytes(16)); 
echo strlen($token);
$servidor = "localhost";
$user = "root";
$contrasena = ""; 
$base_datos = "log";

$coneccion = new mysqli($servidor, $user, $contrasena, $base_datos);

// Validar y filtrar datos de entrada
$usuario = $coneccion->real_escape_string($usuario);
//contraseña en md5, crc32, crypt, sha1
$passw_hashed = md5($passw); 
$passw1= crc32($passw_hashed);
$salt = bin2hex(random_bytes(16));
$passw2=crypt($passw1, '$2a$12$' . $salt);
$passw3=sha1($passw2);
// Consulta preparada para evitar inyecciones SQL
$query = "INSERT INTO users (usuario, salt, contrasena,email,token,id_cargo) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $coneccion->prepare($query);
$stmt->bind_param("ssssss", $usuario,$salt, $passw3, $email, $token,$cargo);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    // Se insertó el usuario exitosamente, mostrar un mensaje de éxito
    echo '<script>alert("Se insertó el usuario exitosamente."); window.location.href = "../index.html";</script>';
} else {
    // Error al insertar el usuario, mostrar mensaje de error
    echo '<script>alert("Error al insertar el usuario."); window.location.href = "../registrar/registro.html";</script>';
}

$stmt->close();
$coneccion->close();
?>
