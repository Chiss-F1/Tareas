<html>
    <head><title>Validacion A4</title></head>
<body>
    <form method="post">
        <label for="postal">Código postal:</label>
        <input name="postal" type="text"/>
        <label for="matricula">Matrícula:</label>
        <input name="matricula" type="text"/>
        <label for="nombre">Nombre:</label>
        <input name="nombre" type="text"/>
        <label for="hora">Hora:</label>
        <input name="hora" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    $postal = $_POST['postal'] ?? '';
    if (preg_match('/^\d{5}$/', $postal)) {
        echo "Código postal válido ";
    } else {
        echo "Código postal no válido ";
    }
    $matricula = $_POST['matricula'] ?? '';
    if (preg_match('/^[0-9]{4}[BCDFGHJKLMNPRSTVWXYZ]{3}$/', $matricula)) {
        echo "Matrícula válida ";
    } else {
        echo "Matrícula no válida ";
    }
    $nombre = $_POST['nombre'] ?? '';
    if (preg_match('/^[A-Za-z\s]+$/', $nombre)) {
        echo "Nombre válido ";
    } else {
        echo "Nombre no válido ";
    }
    $hora = $_POST['hora'] ?? '';
    if (preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora)) {
        echo "Hora válida ";
    } else {
        echo "Hora no válida ";
    }
    ?>
</body>
</html>