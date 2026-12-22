<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
// El formulario se rellena con los datos del libro
$libro
= buscarLibro(leerId($_GET));
$accion
= 'update.php';
$textoBoton = 'Guardar cambios';
$titulo
= 'Edición de libro';
$claseContenedor = 'contenedor--estrecho';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/formulario_libro.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
Y src/biblioteca/update.php, que recibe el formulario y ejecuta el UPDATE:
<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
$id
= leerId($_POST);
$datos = datosLibroDesdePost();
$datos['id'] = $id;
try {
    // El WHERE es imprescindible: sin él se modificarían TODOS los libros
    $sql = "UPDATE libros SET
                titulo = :titulo,
                autor = :autor,
                isbn = :isbn,
                fecha_publicacion = :fecha_publicacion,
                paginas = :paginas,
                precio = :precio
            WHERE id = :id";
    $sentencia = conectar()->prepare($sql);
    $sentencia->execute($datos);
    redirigir('success.php?ok=update');
} catch (Throwable $error) {
    error_log($error->getMessage());
    if ($error->getCode() === '23000') {
        redirigir('error.php?error=duplicado');
    }
    redirigir('error.php?error=update');
}