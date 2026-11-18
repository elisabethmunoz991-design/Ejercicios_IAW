<?php
// BORRAR una tienda. Recibe el id por POST desde delete.php y redirige.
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

    if (!isset($_POST['id'])) {
        header('Location: error.php?error=id');
        exit;
    }
    $id = $_POST['id'];

    $sql = "DELETE FROM mercadona WHERE id = :id";
    $sentencia_preparada = $pdo->prepare($sql);
    $datos = ['id' => $id];
    $sentencia_preparada->execute($datos);

    header('Location: exito.php?ok=destroy');
    exit;
} catch (\Throwable $error) {
    header('Location: error.php?error=destroy');
    exit;
}
