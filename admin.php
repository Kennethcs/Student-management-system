<?php
// Inicializar la variable de mensaje
$mensaje = "";

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si todos los campos del formulario están llenos
    if (!empty($_POST["nombre"]) && !empty($_POST["primerApellido"]) && !empty($_POST["segundoApellido"]) && !empty($_POST["contrasena"]) && !empty($_POST["direccion"]) && !empty($_POST["rol"]) && !empty($_POST["correo_electronico"])) {
        // Conexión a la base de datos (usando mysqli)
        $cons_usuario = "root";
        $cons_contra = "";
        $cons_base_datos = "dbnuevo";
        $cons_equipo = "localhost";

        $nombre = $_POST['nombre'];
        $primerApellido = $_POST['primerApellido'];
        $segundoApellido = $_POST['segundoApellido'];
        $contrasena = $_POST['contrasena'];
        $direccion = $_POST['direccion'];
        $rol = $_POST['rol'];
        $correo_electronico = $_POST['correo_electronico'];

        // Crear conexión
        $enlace = mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);

        // Verificar la conexión
        if (!$enlace) {
            $mensaje = "Error: No se pudo conectar a MySQL." . PHP_EOL;
            $mensaje .= "Error de depuración: " . mysqli_connect_error() . PHP_EOL;
        } else {
            // Verificar si ya existe un registro con el mismo correo electrónico
            $sql_verificar = "SELECT * FROM registro WHERE correo_electronico = '$correo_electronico'";
            $resultado_verificar = mysqli_query($enlace, $sql_verificar);

            if (mysqli_num_rows($resultado_verificar) > 0) {
                $mensaje = "Ya existe un registro con este correo electrónico";
            } else {
                // Insertar datos en la base de datos
                $sql = "INSERT INTO registro (nombre, primerApellido, segundoApellido, contrasena, direccion, rol, correo_electronico)
                        VALUES ('$nombre', '$primerApellido', '$segundoApellido', '$contrasena', '$direccion', '$rol', '$correo_electronico')";

                if (mysqli_query($enlace, $sql)) {
                    $mensaje = "Registro exitoso";
                    // Redirigir al usuario a admin.php
                    header("Location: admin.php");
                    exit();
                } else {
                    $mensaje = "Error: No se pudo ejecutar $sql. " . mysqli_error($enlace);
                }
            }

            // Cerrar la conexión
            mysqli_close($enlace);
        }
    } else {
        $mensaje = "Por favor complete todos los campos del formulario";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro de Estudiante</title>
</head>
<body>
    <h1>Formulario de Registro de Estudiante</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required><br><br>
        
        <label for="primerApellido">Primer Apellido:</label>
        <input type="text" id="primerApellido" name="primerApellido" required><br><br>
        
        <label for="segundoApellido">Segundo Apellido:</label>
        <input type="text" id="segundoApellido" name="segundoApellido" required><br><br>
        
        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required><br><br>
        
        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required><br><br>
        
        <label for="rol">Rol:</label>
        <select id="rol" name="rol">
            <option value="estudiante">Estudiante</option>
            <option value="profesor">Profesor</option>
            <option value="administrador">Administrador</option>
        </select><br><br>
        
        <label for="correo_electronico">Correo Electrónico:</label>
        <input type="email" id="correo_electronico" name="correo_electronico" required><br><br>
        
        <input type="submit" value="Registrar">
    </form>

    <!-- Mostrar el mensaje de PHP después del formulario -->
    <script type="text/javascript">
        window.onload = function() {
            // Obtener el mensaje de PHP
            var mensaje = "<?php echo $mensaje; ?>";
            
            // Mostrar un alert con el mensaje si no está vacío
            if (mensaje.trim() !== "") {
                alert(mensaje);
            }
        };
    </script>
</body>
</html>



