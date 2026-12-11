<?php
// Número fijo de prueba
$numero = "00092";
// Días jugados al azar entre 1 y 100.000
$dias_jugados = random_int(1, 100000);
// Coste total simulado a 20 € por día
$gasto = $dias_jugados * 20;
// Años enteros (redondea hacia abajo)
$anios = floor($dias_jugados / 365);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la simulación</title>
    <style>
        /* Fondo oscuro y texto centrado */
        body {
            background: #0f172a;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        /* Caja principal centrada */
        .resultado {
            background: #1e293b;
            padding: 40px;
            border-radius: 20px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 20px #0005;
        }

        h1 {
            color: #4ade80;
        }

        h2 {
            font-size: 45px;
            letter-spacing: 8px;
        }

        /* Bloques de cada dato */
        .dato {
            background: #334155;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 20px;
        }

        .cantidad {
            font-size: 32px;
            font-weight: bold;
            margin-top: 10px;
        }

        .subtitulo {
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="resultado">
        <h1>¡Número encontrado!</h1>

        <p class="subtitulo">Datos ficticios de prueba</p>

        <!-- Imprime el número de prueba -->
        <h2><?php echo $numero; ?></h2>

        <div class="dato">
            Coste simulado
            <div class="cantidad">
                <!-- Formatea el gasto con miles y sin decimales -->
                <?php echo number_format($gasto, 0, ',', '.'); ?> €
            </div>
        </div>

        <div class="dato">
            Años completos
            <div class="cantidad">
                <?php echo $anios; ?> años
            </div>
        </div>
    </div>
</body>
</html>