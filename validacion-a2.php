<html>
    <head><title>Validacion A2</title></head>
<body>
    <form method="post">
        <input name="edad" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    $edad = filter_var($_POST['edad'] ?? '', FILTER_VALIDATE_INT, ["options" => ["min_range" => 18, "max_range" => 99]]);
    if ($edad == true) {
        echo "Edad válida";
    } else {
        echo "Edad no válida";
    }
    ?>
</body>
</html>