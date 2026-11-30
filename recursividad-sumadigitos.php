<html>
    <head><title>Recurisividad contar</title></head>
<body>
<?php
function sumaDigitos($n){
    if ($n < 1){
        return 0;
    }
    return ($n % 10) + sumaDigitos(intdiv($n, 10));
}
echo sumaDigitos(1234);
?>
</body>
</html>