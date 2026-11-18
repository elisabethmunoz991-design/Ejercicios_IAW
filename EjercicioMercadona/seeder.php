<?php
// SEEDER: rellena la tabla mercadona con datos de prueba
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

    $pdo->exec("DELETE FROM mercadona"); // vaciamos la tabla antes de insertar

    // Sentencia preparada -> evita inyecciones SQL
    $sql = "INSERT INTO mercadona (direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual)
            VALUES (:direccion, :localidad, :fecha_apertura, :encargado, :telefono, :ingreso_anual)";
    $sentencia_preparada = $pdo->prepare($sql);

    $tiendas = [
        ['direccion' => 'Calle Recogidas 45',        'localidad' => 'Granada', 'fecha_apertura' => '2005-03-14', 'encargado' => 'Lucía Fernández Ruiz',   'telefono' => '958123456', 'ingreso_anual' => 2500000.500],
        ['direccion' => 'Avenida de la Constitución 12', 'localidad' => 'Granada', 'fecha_apertura' => '2010-09-01', 'encargado' => 'Javier Martín López',    'telefono' => '958654321', 'ingreso_anual' => 3100000.000],
        ['direccion' => 'Calle Real 8',              'localidad' => 'Armilla', 'fecha_apertura' => '2015-06-20', 'encargado' => 'Carmen Ortega Vidal',    'telefono' => null,        'ingreso_anual' => 1800000.250],
        ['direccion' => 'Avenida de Andalucía 3',    'localidad' => 'Maracena','fecha_apertura' => '2018-11-05', 'encargado' => 'Pablo Sánchez Moreno',   'telefono' => '958777888', 'ingreso_anual' => 0],
    ];

    foreach ($tiendas as $tienda) {
        $sentencia_preparada->execute($tienda);
        echo 'Insert ok<br>';
    }
} catch (\Throwable $error) {
    echo 'Se ha producido un error, aquí más información: ';
    echo $error->getMessage();
}
