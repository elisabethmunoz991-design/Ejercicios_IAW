<?php
// Un solo exito.php para todas las acciones: el mensaje llega en ?ok=
$mensaje = 'La acción se ha ejecutado correctamente.';
if (isset($_GET['ok'])) {
    $ok = $_GET['ok'];
    $mensajes = [
        'store'   => 'La tienda se ha dado de alta correctamente.',
        'update'  => 'La tienda se ha actualizado correctamente.',
        'destroy' => 'La tienda se ha borrado correctamente.',
    ];
    if (isset($mensajes[$ok])) {
        $mensaje = $mensajes[$ok];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operación correcta</title>
</head>
<body>
    <h1><?= $mensaje ?></h1>
    <h2>
        <a href="create.php">Crear otra tienda</a><br>
        <a href="index.php">Volver al listado</a>
    </h2>
</body>
</html>
