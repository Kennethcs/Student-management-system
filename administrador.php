<?php
// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar_usuario"])) {
    // Verificar si se han proporcionado todos los datos necesarios
    if (!empty($_POST["nombre"]) && !empty($_POST["primerApellido"]) && !empty($_POST["segundoApellido"]) && !empty($_POST["contrasena"]) && !empty($_POST["direccion"]) && !empty($_POST["rol"]) && !empty($_POST["correoElectronico"])) {
        // Conexión a la base de datos (usando mysqli)
        $cons_usuario = "root";
        $cons_contra = "";
        $cons_base_datos = "dbnuevo"; // Nombre de tu base de datos
        $cons_equipo = "localhost";

        // Obtener los datos del formulario
        $nombre = $_POST["nombre"];
        $primerApellido = $_POST["primerApellido"];
        $segundoApellido = $_POST["segundoApellido"];
        $contrasena = $_POST["contrasena"];
        $direccion = $_POST["direccion"];
        $rol = $_POST["rol"];
        $correoElectronico = $_POST["correoElectronico"];

        // Crear conexión
        $enlace = mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);

        // Verificar la conexión
        if (!$enlace) {
            die("Error: No se pudo conectar a MySQL. " . mysqli_connect_error());
        }

        // Consulta SQL para verificar si el correo electrónico ya existe
        $sql_check_email = "SELECT correo_electronico FROM registro WHERE correo_electronico = '$correoElectronico'";

        // Ejecutar la consulta
        $result_check_email = mysqli_query($enlace, $sql_check_email);

        // Verificar si se encontraron resultados
        if (mysqli_num_rows($result_check_email) > 0) {
            // El correo electrónico ya existe en la base de datos
            echo '<div class="container mt-3"><div class="alert alert-danger" role="alert">El correo electrónico ya está registrado.</div></div>';
        } else {
            // Consulta SQL para insertar un nuevo registro
            $sql_insert = "INSERT INTO registro (nombre, primerApellido, segundoApellido, contrasena, direccion, rol, correo_electronico) VALUES ('$nombre', '$primerApellido', '$segundoApellido', '$contrasena', '$direccion', '$rol', '$correoElectronico')";

            // Ejecutar la consulta de inserción
            if (mysqli_query($enlace, $sql_insert)) {
                echo '<div class="container mt-3"><div class="alert alert-success" role="alert">Usuario agregado correctamente.</div></div>';
            } else {
                echo "Error: " . $sql_insert . "<br>" . mysqli_error($enlace);
            }
        }

        // Cerrar la conexión
        mysqli_close($enlace);
    } else {
        echo '<div class="container mt-3"><div class="alert alert-danger" role="alert">Por favor complete todos los campos del formulario.</div></div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="imagenes/bused4.png" alt="Logo" width="525">
        </div>
        <h1>Agregar Usuario</h1>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="bg-primary p-4 rounded">
            <div class="mb-3">
                <label for="nombre" class="form-label text-light">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="primerApellido" class="form-label text-light">Primer Apellido</label>
                <input type="text" class="form-control" id="primerApellido" name="primerApellido" required>
            </div>
            <div class="mb-3">
                <label for="segundoApellido" class="form-label text-light">Segundo Apellido</label>
                <input type="text" class="form-control" id="segundoApellido" name="segundoApellido" required>
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label text-light">Contraseña</label>
                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
            </div>
            <div class="mb-3">
                <label for="direccion" class="form-label text-light">Dirección</label>
                <input type="text" class="form-control" id="direccion" name="direccion" required>
            </div>
            <div class="mb-3">
                <label for="rol" class="form-label text-light">Rol</label>
                <select class="form-select" id="rol" name="rol" required>
                    <option value="estudiante">Estudiante</option>
                    <option value="profesor">Profesor</option>
                    <option value="administrador">Administrador</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="correoElectronico" class="form-label text-light">Correo Electrónico</label>
                <input type="email" class="form-control" id="correoElectronico" name="correoElectronico" required>
            </div>
            <button type="submit" class="btn btn-light" name="agregar_usuario">Agregar Usuario</button>
        </form>
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-danger">Salir</a>
        </div>
    </div>
</body>

</html>
