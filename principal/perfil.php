<!DOCTYPE html>
<html lang="es">
<head>
<style>
   
   input[type="submit"] {
               max-width: 800px;
               display: block;
               margin: 0 auto; /* Centra el botón horizontalmente */
               padding: 15px 30px; /* Ajusta el espaciado interno del botón */
               font-size: 20px; /* Tamaño de fuente */
               background-color:  #0056b3; /* Color de fondo azul oscuro */
               color: #ffffff; /* Color de letra blanco */
               border: none;
               border-radius: 5px;
               cursor: pointer;
           }
   
   
   </style>
   
   <body>
       <form action="../principal/menudinamico.html" method="post">
           <input type="submit" value="Regresar">
       </form>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../imagenes/6.jpg'); /* Ruta de tu imagen de fondo */
            background-size: cover; /* Ajustar el tamaño de la imagen para cubrir todo el cuerpo */
            background-repeat: no-repeat; /* Evitar que la imagen se repita */
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .profile {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }
        .profile img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        .profile h2 {
            color: #555;
        }
        .profile p {
            color: #777;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Perfil de Usuario</h1>
    <div class="profile">
        <?php
        // Conexión a la base de datos
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "log";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Verificar la conexión
        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }

        // Consulta para obtener los datos del usuario
        $sql = "SELECT * FROM users WHERE id= 14"; // Modifica esta consulta según tu estructura de base de datos y cómo identifiques al usuario
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Imprimir los datos del usuario
            $row = $result->fetch_assoc();
            echo "<h2>" . $row['usuario'] . "</h2>";
            echo "<h2>" . $row['email'] . "</h2>";
            
          
        } else {
            echo "No se encontraron datos del usuario.";
        }

        // Cerrar la conexión
        $conn->close();
        ?>
    </div>

</div>

</body>
</html>