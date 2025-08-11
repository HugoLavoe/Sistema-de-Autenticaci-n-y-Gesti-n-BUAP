<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Conexión a la base de datos (ajusta estos valores según tu configuración)
    $servidor = "localhost";
    $usuario_db = "root";
    $contraseña_db = "";
    $nombre_db = "log";

    $conexion = new mysqli($servidor, $usuario_db, $contraseña_db, $nombre_db);

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Verificar si el correo electrónico proporcionado coincide con alguno en la base de datos
    $consulta = $conexion->prepare("INSERT INTO reset_tokens (email, token) VALUES (?, ?)");
    
    if ($consulta === false) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }
    
    // Generar un token único para el enlace de restablecimiento de contraseña
    $token = bin2hex(random_bytes(32)); // Genera un token aleatorio de 32 bytes

    // Vincular los parámetros a la consulta
    $consulta->bind_param("ss", $email, $token);
    
    // Ejecutar la consulta
    $resultado = $consulta->execute();

    if ($resultado === false) {
        die("Error en la ejecución de la consulta: " . $conexion->error);
    }

    // Construir el enlace de restablecimiento de contraseña
    $url_reset_password = "http://localhost/producto_final/contrasena/reset_password.php?token=$token";

    // Mostrar el enlace de restablecimiento de contraseña al usuario
    echo "Se ha enviado un enlace de restablecimiento de contraseña a $email: <a href='$url_reset_password'>$url_reset_password</a>";

    $conexion->close();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperación de Contraseña</title>
<link rel="stylesheet" href="../contrasena/contrasena.css">
</head>
<body>
    <div class="container">
        <h2>Recuperación de Contraseña</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Enviar Correo de Recuperación</button>
        </form>
        <a href="../index.html" class="return-link">Regresar a la página principal</a>
    </div>
</body>
</html>
