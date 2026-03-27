<?php
// Iniciar sesión
session_start();

// Verificar si el usuario ha iniciado sesión y tiene el rol de estudiante
if (isset($_SESSION['correoElectronico']) && $_SESSION['rol'] === 'estudiante') {
    // Mostrar el mensaje de bienvenida
    $mensaje = "¡Hola, estudiante!";
} else {
    // Si no ha iniciado sesión o no tiene el rol correcto, redirigirlo a la página de inicio
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiante</title>
    <!-- Agregar cualquier estilo adicional que desees -->
</head>
<body>
    <h1>Bienvenido Estudiante</h1>
    <?php if (!empty($mensaje)) : ?>
        <p><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <!-- Botón de salida -->
    <form action="index.php" method="post">
        <button type="submit" name="logout">Salir</button>
    </form>
</body>
</html>

