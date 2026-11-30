<html>
    <head><title>Validacion A5</title></head>
<body>
    <form method="post">
        <input name="comentario" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    $comentario = htmlspecialchars(trim($_POST['comentario'] ?? ''));
    ?>
</body>
</html>