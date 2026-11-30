<html>
    <head><title>Recurisividad contar</title></head>
<body>
<?php
function contarDigitos($n){
    if ($n < 10){
        return 1;
    }
    return 1 + contarDigitos(intdiv($n, 10));
}
echo contarDigitos(12345);
?>
</body>
</html>