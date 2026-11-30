<html>
    <head><title>Recurisividad palindromo</title></head>
<body>
<?php
function invertir($texto){
    if ($texto == ""){
        return "";
    }
    return substr($texto, -1) . invertir(substr($texto, 0, -1));
}
function esPalindromo($texto){
    $texto = str_replace(" ", "", $texto);
    $texto = strtolower($texto);
    $reves = invertir($texto);
    return $texto == $reves;
}
echo esPalindromo("12321") ? "Es palíndromo" : "No es palíndromo";
?>
</body>
</html>