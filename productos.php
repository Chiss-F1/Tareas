<?php
// Array asociativo producto => precio (mínimo 4 productos)
$productos = [
    "Teclado" => 45.99,
    "Ratón"   => 25.50,
    "Monitor" => 150,
    "Auriculares"  => 39
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
</head>
<body>

    <form action="productos.php" method="POST">
        <input type="hidden" name="productos" value='<?php echo htmlspecialchars(json_encode($productos), ENT_QUOTES); ?>'>
        <button type="submit">Enviar</button>
    </form>

    <?php
    if (isset($_POST["productos"])) {
        // Recibir y decodificar como en los apuntes
        $datos = json_decode($_POST["productos"] ?? "", true);

        if (!is_array($datos)) {
            echo "Datos no válidos";
        } else {
            echo "<br><table border='1'>";
            echo "<tr><th>Producto</th><th>Precio</th></tr>";

            foreach ($datos as $producto => $precio) {
                echo "<tr>";
                echo "<td>$producto</td>";
                echo "<td>$precio €</td>";
                echo "</tr>";
            }

            echo "</table>";
        }
    }
    ?>
    </body>
</html>