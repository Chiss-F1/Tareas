<html>
    <head><title>Validacion A3</title></head>
<body>
    <form method="post">
        <input name="URL" type="text"/>
        <input name="IP" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    $URL = filter_var($_POST['URL'] ?? '', FILTER_VALIDATE_URL);
    $IP = filter_var($_POST['IP'] ?? '', FILTER_VALIDATE_IP);
    if ($URL == true) {
        echo "URL válida";
    } else {
        echo "URL no válida";
    }
    if ($IP == true) {
        echo "IP válida";
    } else {
        echo "IP no válida";
    }
    ?>
</body>
</html>