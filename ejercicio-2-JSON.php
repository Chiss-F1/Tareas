<html>
    <head><title>JSON ejercicio 2</title></head>
    <body>
    <?php
    $datos = [
        'nombre' => 'Carlos',
        'edad'   => 20,
        'notas'  => [6.5, 8.0, 9.0]
    ];
    // Generar cadenas
    $json = json_encode($datos);
    // Mostrar cadenas y longitudes
    echo "<strong>json_encode:</strong> $json<br>";
    // Recuperar los arrays
    $recuperadoJson = json_decode($json, true);
    $notas = $recuperadoJson['notas'];
    $media = array_sum($notas) / count($notas);
    echo "El alumno {$recuperadoJson['nombre']} tiene una media de notas de $media<br>";
    ?>
    </body>
</html>