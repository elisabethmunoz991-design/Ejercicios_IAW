<?php
// EDITAR: igual que create.php pero con los datos ya rellenos y enviando a update.php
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
    <title>Edición de tienda</title>
</head>
<body>
    <h1>Edición de tienda</h1>
    <h2><a href="index.php">Volver al listado</a></h2>

    <form action="update.php" method="post">
        <!-- El id viaja escondido: tiene que formar parte del formulario -->
        <input type="hidden" name="id" value="<?= $fila['id'] ?>">
        <label for="direccion">Dirección:</label>
        <input type="text"
               name="direccion"
               id="direccion"
               value="<?= htmlspecialchars($fila['direccion'] ?? '') ?>"
               placeholder="Ej.: Calle Recogidas 45"
               required
               maxlength="150">
        <br>
        <label for="localidad">Localidad:</label>
        <input type="text"
               name="localidad"
               id="localidad"
               value="<?= htmlspecialchars($fila['localidad'] ?? '') ?>"
               placeholder="Ej.: Granada"
               required
               maxlength="100">
        <br>
        <label for="fecha_apertura">Fecha de apertura:</label>
        <input type="date"
               name="fecha_apertura"
               id="fecha_apertura"
               value="<?= htmlspecialchars($fila['fecha_apertura'] ?? '') ?>"
               required>
        <br>
        <label for="encargado">Encargado:</label>
        <input type="text"
               name="encargado"
               id="encargado"
               value="<?= htmlspecialchars($fila['encargado'] ?? '') ?>"
               placeholder="Ej.: Lucía Fernández Ruiz"
               required
               maxlength="150">
        <br>
        <label for="telefono">Teléfono:</label>
        <input type="tel"
               name="telefono"
               id="telefono"
               value="<?= htmlspecialchars($fila['telefono'] ?? '') ?>"
               placeholder="Opcional. Ej.: 958123456"
               maxlength="12">
        <br>
        <label for="ingreso_anual">Ingreso anual (€):</label>
        <input type="number"
               name="ingreso_anual"
               id="ingreso_anual"
               value="<?= htmlspecialchars($fila['ingreso_anual'] ?? '') ?>"
               placeholder="Ej.: 2500000.500"
               min="0"
               max="9999999.999"
               step="0.001">
        <br>
        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>
