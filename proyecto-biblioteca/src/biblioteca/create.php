<?php
require __DIR__ . '/includes/funciones.php';
// Valores iniciales del formulario (un libro vacío)
$libro = [
    'titulo' => '',
    'autor' => '',
    'isbn' => '',
    'fecha_publicacion' => '',
    'paginas' => '',
    'precio' => 0,
];
$accion = 'store.php';
$textoBoton = 'Añadir libro';
$titulo = 'Alta de libro';
$claseContenedor = 'contenedor--estrecho';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/formulario_libro.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>