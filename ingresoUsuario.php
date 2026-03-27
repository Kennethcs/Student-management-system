<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    // Conexión a la base de datos (usando mysqli)
    $cons_usuario = "root";
    $cons_contra = "";
    $cons_base_datos = "dbnuevo";
    $cons_equipo = "localhost";

    $obj_conexion = mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);

    // Verificar la conexión
    if (!$obj_conexion) {
        echo "<h3 align='center'>No se ha podido conectar PHP - MySQL, verifique sus datos.</h3><hr><br>";
    } else {
        echo "<h3 align='center'>Conexion Exitosa PHP - MySQL</h3><hr><br>";
    }

    if ((!empty($_POST["correoElectronico"])) and (!empty($_POST["contrasena"])) and (!empty($_POST["rol"]))) {
        $correo_electronico = $_POST['correoElectronico'];
        $contrasena = $_POST['contrasena'];
        $rol = $_POST['rol'];
        $sql = "SELECT * FROM registro WHERE correo_electronico = '$correo_electronico' AND contrasena = '$contrasena' AND rol = '$rol'";
        $resultado = $obj_conexion->query($sql);
        if ($resultado->num_rows > 0) {
            // El usuario se encontró, realizar acciones necesarias (por ejemplo, iniciar sesión)
            echo "<table align='center' border='2'>";
            echo "<tr><th>Nombre</th><th>Correo Electrónico</th><th>Rol</th></tr>";
            while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $fila["nombre"] . "</td>";
                echo "<td>" . $fila["correo_electronico"] . "</td>";
                echo "<td>" . $fila["rol"] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            // El usuario no se encontró, mostrar un mensaje de error o redirigir a una página de inicio de sesión
            echo "Correo electrónico, contraseña o rol incorrectos.";
        }
    } else {
        $mensaje = "Por favor complete el formulario";
        // Verifiquemos si se está estableciendo correctamente el mensaje
        // echo "Mensaje: $mensaje"; 
    }

    // Redirigir solo si el mensaje está configurado y no hay resultados de búsqueda
    if (isset($mensaje) && !isset($fila)) {
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }
?>
<script type="text/javascript">
    window.onload = function() {
        // Obtener el mensaje de PHP
        var mensaje = "<?php echo $mensaje; ?>";
        
        // Mostrar un alert con el mensaje
        alert(mensaje);
    };
</script>
</body>
</html>

