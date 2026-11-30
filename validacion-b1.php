<html>
    <head><title>Validacion B1</title></head>
<body>
    <form method="post">
        <input name="dni" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    function validarDNI (string $dni): bool {
    if (preg_match('/^[0-9]{8}[A-Z]$/', $dni)){
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        $numero = substr($dni, 0, 8);
        $letra = substr($dni, -1);
        $indice = $numero % 23;
        return $letra === $letras[$indice];
    }
    return false;
    }
    validarDNI($_POST['dni'] ?? '');
    ?>
</body>
</html>