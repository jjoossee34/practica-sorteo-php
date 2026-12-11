

<!DOCTYPE html>
<html>
<head>
    <!-- Título de la pestaña -->
    <title>Formulario de comprobación</title>
</head>
<body>
    <h2>Formulario de números</h2>

    <!-- Envía los datos por URL (GET) al script procesa2.php -->
    <form action="procesa2.php" method="GET">
        <label for="numero">Introduce el número:</label>
        <!-- Campo numérico -->
        <input type="number" name="numero" id="numero">
        <!-- Botón de envío -->
        <input type="submit" name="enviar" value="Comprobar número">
        <!-- Limpia el formulario -->
        <input type="reset" name="borrar" value="Borrar datos">
    </form>
</body>
</html>