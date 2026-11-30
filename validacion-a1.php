<html>
    <head><title>Validacion A1</title></head>
<body>
    <form method="post">
        <input name="email" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    $email = $_POST['email'] ?? '';
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email válido";
    } else {
        echo "Email no válido";
    }
    ?>
</body>
</html>