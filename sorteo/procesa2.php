
<?php

// Genera un número aleatorio de 5 dígitos (rellena con ceros delante) y lo compara con lo recibido
function comprobarsorteo($entrada)
{
    $numero_aleatorio = sprintf("%05d", random_int(0, 99999));

    if ($entrada == $numero_aleatorio) {
        return true;
    } else {
        return false;
    }
}

$mensaje = "";

// Mira si ha llegado "numero" por GET y no está vacío
if (isset($_GET["numero"]) && $_GET["numero"] !== "")
{
    // Quita espacios de los lados y escapa caracteres HTML
    $numero = trim($_GET["numero"]);
    $numero = htmlspecialchars($numero);

    // Comprueba si coincide y arma el mensaje
    if (comprobarsorteo($numero)) {
        $mensaje = "Tu número " . $numero . " coincide.";
    } else {
        $mensaje = "Tu número " . $numero . " no coincide.";
    }
}
else
{
    $mensaje = "No ha introducido ningún número";
}

// Muestra el resultado en pantalla
print("<p>" . $mensaje . "</p>");

?>
<?php