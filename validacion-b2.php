<html>
    <head><title>Validacion B2</title></head>
<body>
    <form method="post">
        <input name="fecha" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    function validarFecha (string $fecha): bool {
    if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha, $matches)) {
        $a = $matches[0];
        $m = $matches[1];
        $d = $matches[2];
        return checkdate($m, $d, $a);
    }
    return false;
    }
    validarFecha($_POST['fecha'] ?? '');
    ?>
</body>
</html>