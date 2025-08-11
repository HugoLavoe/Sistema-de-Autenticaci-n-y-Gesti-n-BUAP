<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['username'];
    $passw = $_POST['password'];
    $email = $_POST['email'];

    // Generar un token único para el enlace de restablecimiento de contraseña
    $token = bin2hex(random_bytes(16)); // Genera un token aleatorio de 16 bytes

    // Conexión a la base de datos
    $servidor = "localhost";
    $usuario_db = "root";
    $contraseña_db = "";
    $nombre_db = "log";

    $conexion = new mysqli($servidor, $usuario_db, $contraseña_db, $nombre_db);

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Validar y filtrar datos de entrada
    $usuario = $conexion->real_escape_string($usuario);
    $passw_hashed = md5($passw); // Hash de la contraseña (md5 en este ejemplo)
    $salt = bin2hex(random_bytes(16)); // Genera un salt aleatorio de 16 bytes
    $passw_hashed_and_salted = sha1($passw_hashed . $salt); // Hash de la contraseña + salt

    // Consulta preparada para actualizar la contraseña del usuario
    $consulta = $conexion->prepare("UPDATE users SET contrasena = ?, token = ? WHERE usuario = ?");
    $consulta->bind_param("sss", $passw_hashed_and_salted, $token, $usuario);
    $consulta->execute();

    if ($consulta->affected_rows > 0) {
        // Se actualizó la contraseña exitosamente, mostrar un mensaje de éxito
        echo '<script>alert("Se actualizó la contraseña exitosamente."); window.location.href = "../index.html";</script>';
    } else {
        // Error al actualizar la contraseña, mostrar mensaje de error
        echo '<script>alert("Error al actualizar la contraseña."); window.location.href = "../index.html";</script>';
    }

    $conexion->close();
}

?>
