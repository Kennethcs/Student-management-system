<?php
// Inicializar la variable de mensaje
$mensaje = "";

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si se han proporcionado credenciales
    if (!empty($_POST["correoElectronico"]) && !empty($_POST["contrasena"]) && !empty($_POST["rol"])) {
        // Conexión a la base de datos (usando mysqli)
        $cons_usuario = "root";
        $cons_contra = "";
        $cons_base_datos = "dbnuevo"; // Nombre de tu base de datos
        $cons_equipo = "localhost";

        // Obtener las credenciales del formulario
        $correoElectronico = $_POST['correoElectronico'];
        $contrasena = $_POST['contrasena'];
        $rol = $_POST['rol'];

        // Crear conexión
        $enlace = mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);

        // Verificar la conexión
        if (!$enlace) {
            die("Error: No se pudo conectar a MySQL. " . mysqli_connect_error());
        }

        // Consulta SQL para verificar las credenciales
        $sql = "SELECT * FROM registro WHERE correo_electronico = '$correoElectronico' AND contrasena = '$contrasena' AND rol = '$rol'";

        // Ejecutar la consulta
        $resultado = mysqli_query($enlace, $sql);

        // Verificar si se encontraron resultados
        if (mysqli_num_rows($resultado) == 1) {
            // Iniciar sesión (puedes manejar esto de forma diferente según tus necesidades)
            session_start();
            $_SESSION['correoElectronico'] = $correoElectronico;
            $_SESSION['rol'] = $rol;

            // Redirigir al usuario según su rol
            switch ($rol) {
                case 'estudiante':
                    header("Location: estudiante.php");
                    exit();
                    break;
                case 'administrador':
                    header("Location: administrador.php");
                    exit();
                    break;
                case 'profesor':
                    header("Location: profesor.php");
                    exit();
                    break;
                default:
                    // Si el rol no coincide con ninguno de los esperados, redirigir a una página de error
                    header("Location: error.php");
                    exit();
                    break;
            }
        } else {
            $mensaje = "Credenciales incorrectas. Por favor, inténtelo de nuevo.";
        }

        // Cerrar la conexión
        mysqli_close($enlace);
    } 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <!-- Agregar cualquier estilo adicional que desees -->
</head>
<body>
    <h1>Iniciar Sesión</h1>
    <?php if (!empty($mensaje)) : ?>
        <p><?php echo $mensaje; ?></p>
        <form method="post" action="index.php">
            <button type="submit">Aceptar</button>
        </form>
    <?php endif; ?>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">



    </form>
</body>
</html>
