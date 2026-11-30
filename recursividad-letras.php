<html>
    <head><title>Recurisividad letras</title></head>
<body>
<?php
function invertir($texto){
    if ($texto == ""){
        return "";
    }
    return substr($texto, -1) . invertir(substr($texto, 0, -1));
}
echo invertir("DAW");
?>
</body>
</html>