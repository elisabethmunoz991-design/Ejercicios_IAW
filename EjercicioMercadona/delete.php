<?php
// CONFIRMAR BORRADO: muestra la tienda y un botón que envía el id por POST a destroy.php
// 1. ¿Me llega el id por GET? Si no, a la página de error
if (!isset($_GET['id'])) {
    header('Location: error.php?error=id');
    exit;
}
$id = $_GET['id'];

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
    // 2. Busco la tienda con sentencia preparada
    $sql = "SELECT * FROM mercadona WHERE id = :id";
    $sentencia_preparada = $pdo->prepare($sql);
    $datos = ['id' => $id];
    $sentencia_preparada->execute($datos);
} catch (\Throwable $error) {
    echo 'Se ha producido un error, aquí más información: ';
    echo $error->getMessage();
    exit;
}

// 3. Devuelve una fila o ninguna: si no hay fila, ese id no existe
$fila = $sentencia_preparada->fetch();
if ($fila == null) {
    header('Location: error.php?error=tienda');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de borrado</title>
</head>
<body>
    <h1>Confirmación de borrado</h1>
    <h2><a href="index.php">Volver al listado</a></h2>

    <table border="1">
        <tr>
            <td>#</td>
            <td>Dirección</td>
            <td>Localidad</td>
            <td>Fecha de apertura</td>
            <td>Encargado</td>
            <td>Teléfono</td>
            <td>Ingreso anual (€)</td>
        </tr>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['direccion']) ?></td>
            <td><?= htmlspecialchars($fila['localidad']) ?></td>
            <td><?= $fila['fecha_apertura'] ?></td>
            <td><?= htmlspecialchars($fila['encargado']) ?></td>
            <td><?= htmlspecialchars($fila['telefono'] ?? '') ?></td>
            <td><?= $fila['ingreso_anual'] ?></td>
        </tr>
    </table>

    <!-- Borramos por POST: un enlace GET se podría abrir sin querer -->
    <form action="destroy.php" method="post">
        <input type="hidden" name="id" value="<?= $fila['id'] ?>">
        <button type="submit">Borrar tienda</button>
    </form>
</body>
</html>
