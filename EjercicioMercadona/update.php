<?php
// ACTUALIZAR una tienda. Solo procesa y redirige, no muestra HTML.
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

    // 1. ¿Llegan todos los datos? (igual que store.php, más el id)
    if (
        !isset($_POST['id']) ||
        !isset($_POST['direccion']) ||
        !isset($_POST['localidad']) ||
        !isset($_POST['fecha_apertura']) ||
        !isset($_POST['encargado']) ||
        !isset($_POST['telefono']) ||
        !isset($_POST['ingreso_anual'])
    ) {
        header('Location: error.php?error=datos');
        exit;
    }

    $id = $_POST['id'];
$direccion      = $_POST['direccion'];
    $localidad      = $_POST['localidad'];
    $fecha_apertura = $_POST['fecha_apertura'];
    $encargado      = $_POST['encargado'];
    $telefono       = $_POST['telefono'];
    $ingreso_anual  = $_POST['ingreso_anual'];

    // Los campos opcionales: teléfono vacío -> NULL; ingreso vacío -> 0 (su valor por defecto)
    if ($telefono == '') {
        $telefono = null;
    }
    if ($ingreso_anual == '') {
        $ingreso_anual = 0;
    }

    // 2. UPDATE con sentencia preparada. ¡El WHERE es imprescindible!
    //    Sin WHERE se modificarían TODAS las tiendas.
    $sql = "UPDATE mercadona SET
                direccion      = :direccion,
                localidad      = :localidad,
                fecha_apertura = :fecha_apertura,
                encargado      = :encargado,
                telefono       = :telefono,
                ingreso_anual  = :ingreso_anual
            WHERE id = :id";
    $sentencia_preparada = $pdo->prepare($sql);
    $datos = [
        'id'             => $id,
        'direccion'      => $direccion,
        'localidad'      => $localidad,
        'fecha_apertura' => $fecha_apertura,
        'encargado'      => $encargado,
        'telefono'       => $telefono,
        'ingreso_anual'  => $ingreso_anual,
    ];
    $sentencia_preparada->execute($datos);

    header('Location: exito.php?ok=update');
    exit;
} catch (\Throwable $error) {
    header('Location: error.php?error=update');
    exit;
}
