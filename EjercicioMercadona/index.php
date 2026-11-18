<?php
// LISTADO de todas las tiendas
$host     = 'mysql'; // nombre del contenedor de Docker (sin Docker sería localhost)
$db       = 'siga';
$user     = 'elisa2';
$password = 'elisa2';
$charset  = 'utf8mb4';

// Cadena de conexión (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones de PDO para manejo de errores y seguridad
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    $sql = "SELECT * FROM mercadona";
    $sentencia_preparada = $pdo->prepare($sql);
    $sentencia_preparada->execute();
} catch (\Throwable $error) {
    echo 'Se ha producido un error, aquí más información: ';
    echo $error->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de tiendas Mercadona</title>
</head>
<body>
    <h1>Listado de tiendas Mercadona</h1>
    <h2><a href="create.php">Crear tienda</a></h2>

    <table border="1">
        <tr>
            <td>#</td>
            <td>Dirección</td>
            <td>Localidad</td>
            <td>Encargado</td>
            <td>Operación</td>
        </tr>
        <?php
        // fetch() devuelve una fila cada vez; cuando no quedan devuelve false y el while termina
        while ($fila = $sentencia_preparada->fetch()) {
        ?>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['direccion']) ?></td>
            <td><?= htmlspecialchars($fila['localidad']) ?></td>
            <td><?= htmlspecialchars($fila['encargado']) ?></td>
            <td>
                <a href="show.php?id=<?= $fila['id'] ?>">Ver</a>
                <a href="edit.php?id=<?= $fila['id'] ?>">Editar</a>
                <a href="delete.php?id=<?= $fila['id'] ?>">Borrar</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>
