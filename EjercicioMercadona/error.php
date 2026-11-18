<?php
// Un solo error.php para todo: el motivo llega en ?error=
$mensaje = 'Se ha producido un error.';
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $mensajes = [
        'id'      => 'No se ha indicado ninguna tienda.',
        'tienda'  => 'Esa tienda no existe.',
        'datos'   => 'Faltan datos del formulario.',
        'store'   => 'No se ha podido dar de alta la tienda (¿encargado o dirección repetidos?).',
        'update'  => 'No se ha podido actualizar la tienda (¿encargado o dirección repetidos?).',
        'destroy' => 'No se ha podido borrar la tienda.',
    ];
    if (isset($mensajes[$error])) {
        $mensaje = $mensajes[$error];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
</head>
<body>
    <h1><?= $mensaje ?></h1>
    <h2><a href="index.php">Volver al listado</a></h2>
</body>
</html>
