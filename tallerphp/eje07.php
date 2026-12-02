<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7 ksort() y krsort()</title>
</head>
<body>
<pre>
<?php
$ropa = [48 => "Camisa", 75 => "Pantalon", 26 => "Chaqueta", 35 => "Gorra", 45 => "Camiseta", 22 => "Medias", 17 => "Correa", 15 => "Zapatos"];
print_r($ropa);

ksort($ropa);
print_r($ropa);

krsort($ropa);
print_r($ropa);
?>
</pre>
</body>
</html>