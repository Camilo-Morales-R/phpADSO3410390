<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6 sort() y rsort()</title>
</head>
<body>
<pre>
<?php
$nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
print_r($nombres);

sort($nombres);
print_r($nombres);

rsort($nombres);
print_r($nombres);
?>
</pre>
</body>
</html>