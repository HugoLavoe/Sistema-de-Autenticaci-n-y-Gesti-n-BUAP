<?php
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Función para validar el CAPTCHA
function validarCaptcha($respuesta, $secreto) {
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $datos = array('secret' => $secreto, 'response' => $respuesta);

    $opciones = array(
        'http' => array(
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($datos),
        ),
    );

    $contexto  = stream_context_create($opciones);
    $resultado = file_get_contents($url, false, $contexto);

    return json_decode($resultado)->success;
}

// Procesamiento del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];
    $captcha_respuesta = $_POST["g-recaptcha-response"];
    $captcha_secreto = "6Lfl0XQpAAAAADZzqpKS8eJmr7w89cKNo_RBmv9u";

    // Validar el CAPTCHA
    if (!validarCaptcha($captcha_respuesta, $captcha_secreto)) {
        echo '<script>alert("Error: CAPTCHA no válido."); window.location.href = "index.html";</script>';
        exit(); // Asegura que el script se detenga después de la redirección
    }

    // Validar y filtrar datos de entrada
    $user = mysqli_real_escape_string($conn, $user);
    // Consulta preparada para evitar inyecciones SQL
    $sql = "SELECT salt, contrasena, id_cargo FROM users WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($salt, $contrasena_bd,$id_cargo);
        $stmt->fetch();

    // Verificamos la contraseña
    // Aquí tenemos que aplicar la misma lógica de encriptación que usaste al registrar la contraseña
        $passw_hashed = md5($pass); 
        $passw1= crc32($passw_hashed);
        $passw2=crypt($passw1, '$2a$12$' . $salt);
        $passw3=sha1($passw2);

        if ($contrasena_bd == $passw3) {
            if ($id_cargo == 1) {
                header("location: ./admin/admin.html");
            } elseif ($id_cargo == 2) {
                header("location: ./principal/menudinamico.html");
            } else {
                // El usuario no tiene un cargo válido, redireccionar al inicio de sesión
                echo '<script>alert("Usuario no tiene un cargo válido"); window.location.href = "./index.html";</script>';
            }
        } else {
            // Usuario o contraseña incorrectos, mostrar mensaje de error
            echo '<script>alert("Usuario o contraseña incorrectos"); window.location.href = "./index.html";</script>';
        }
    } else {
        // Usuario no encontrado, mostrar mensaje de error
        echo '<script>alert("Usuario no encontrado"); window.location.href = "./index.html";</script>';
    }
    $stmt->close();
}

$conn->close();
?>
