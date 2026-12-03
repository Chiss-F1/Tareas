<html>
    <head><title>JSON ejercicio 1</title></head>
    <body>
    <?php
    $datos = [
        'nombre' => 'Ana',
        'edad'   => 21,
        'notas'  => [7.5, 8.5, 9.0]
    ];
    // Generar cadenas
    $serializado = serialize($datos);
    $json = json_encode($datos);
    // Mostrar cadenas y longitudes
    echo "<strong>serialize:</strong> $serializado<br>";
    echo "Longitud serialize: " . strlen($serializado) . " caracteres<br><br>";
    echo "<strong>json_encode:</strong> $json<br>";
    echo "Longitud json_encode: " . strlen($json) . " caracteres<br><br>";
    // Recuperar los arrays
    $recuperadoSerialize = unserialize($serializado);
    $recuperadoJson = json_decode($json, true);
    // Comprobar igualdad con ==
    if ($datos == $recuperadoSerialize) {
        echo "unserialize: El array recuperado es igual al original.<br>";
    } else {
        echo "unserialize: El array recuperado NO es igual al original.<br>";
    }
    if ($datos == $recuperadoJson) {
        echo "json_decode: El array recuperado es igual al original.<br>";
    } else {
        echo "json_decode: El array recuperado NO es igual al original.<br>";
    }
    ?>
    </body>
</html>