<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de tienda</title>
</head>
<body>
    <h1>Alta de tienda</h1>
    <h2><a href="index.php">Volver al listado</a></h2>

    <form action="store.php" method="post">
        <label for="direccion">Dirección:</label>
        <input type="text"
               name="direccion"
               id="direccion"
               value=""
               placeholder="Ej.: Calle Recogidas 45"
               required
               maxlength="150">
        <br>
        <label for="localidad">Localidad:</label>
        <input type="text"
               name="localidad"
               id="localidad"
               value=""
               placeholder="Ej.: Granada"
               required
               maxlength="100">
        <br>
        <label for="fecha_apertura">Fecha de apertura:</label>
        <input type="date"
               name="fecha_apertura"
               id="fecha_apertura"
               value=""
               required>
        <br>
        <label for="encargado">Encargado:</label>
        <input type="text"
               name="encargado"
               id="encargado"
               value=""
               placeholder="Ej.: Lucía Fernández Ruiz"
               required
               maxlength="150">
        <br>
        <label for="telefono">Teléfono:</label>
        <input type="tel"
               name="telefono"
               id="telefono"
               value=""
               placeholder="Opcional. Ej.: 958123456"
               maxlength="12">
        <br>
        <label for="ingreso_anual">Ingreso anual (€):</label>
        <input type="number"
               name="ingreso_anual"
               id="ingreso_anual"
               value=""
               placeholder="Ej.: 2500000.500"
               min="0"
               max="9999999.999"
               step="0.001">
        <br>
        <button type="submit">Alta tienda</button>
    </form>
</body>
</html>
