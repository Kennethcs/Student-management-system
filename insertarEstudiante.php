<HTML>

<HEAD>
    <TITLE>InsertarEstudiante.php</TITLE>
</HEAD>


<BODY>
    <?php
    $cons_usuario = "root";
    $cons_contra = "";
    $cons_base_datos = "dbnuevo";
    $cons_equipo = "localhost";


    $obj_conexion =
        mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);


    if ((!empty($_POST["nombre"])) and (!empty($_POST["primerApellido"])) and (!empty($_POST["segundoApellido"])) and (!empty($_POST["correoElectronico"])) and (!empty($_POST["contrasena"])) and (!empty($_POST["direccion"]))) {
        $nombre = $_POST["nombre"];
        $primApellido = $_POST["primerApellido"];
        $segApellido = $_POST["segundoApellido"];
        $email = $_POST["correoElectronico"];
        $contrasena = $_POST["contrasena"];
        $direccion = $_POST["direccion"];
        $rol = "estudiante";
        $sql = "INSERT INTO registro (nombre,primerApellido,segundoApellido,contrasena,direccion,rol,correo_electronico) VALUES ('$nombre','$primApellido','$segApellido','$contrasena','$direccion','$rol','$email')";
        if ($obj_conexion->query($sql) === TRUE){
            $mensaje = "Ingreso exitoso";
            header("refresh:0;url=cursoContabilidad.html");
		}else{
		   echo "No ingreso";
		}
        
            
    } else {
        $mensaje = "Por favor complete el formulario";
        header("refresh:0;url=registroEstudiante.html");
        //echo '<p>Por favor, complete el <a href="registroEstudiante.html">formulario</a></p>';
    }
    ?>


</BODY>

<script type="text/javascript">
    window.onload = function() {
        // Obtener el mensaje de PHP
        var mensaje = "<?php echo $mensaje; ?>";
        
        // Mostrar un alert con el mensaje
        alert(mensaje);
    };
</script>

</HTML>