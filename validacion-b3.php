<html>
    <head><title>Validacion B3</title></head>
<body>
    <form method="post">
        <input name="fecha" type="text"/>
        <input type="submit" value="enviar"/>
    </form>
    <?php
    function validarFechaNacimiento (string $fecha): bool {
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $fecha, $matches)) {
            $d = $matches[1];
            $m = $matches[2];
            $a = $matches[3];

            if (checkdate($m, $d, $a)) {
                $fechaNac = new DateTime("$a-$m-$d");
                $hoy = new DateTime();

                if ($fechaNac > $hoy) {
                    return false;
                }

                $diferencia = $hoy->diff($fechaNac);
                return $diferencia->y <= 120;
            }
        }
        return false;
    }

    if (validarFechaNacimiento($_POST['fecha'] ?? '')) {
        echo "Fecha de nacimiento válida";
    } else {
        echo "Fecha de nacimiento no válida";
    }
    ?>
</body>
</html>