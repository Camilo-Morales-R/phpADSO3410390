<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 20 in_array()</title>
</head>
<body>
<?php
$nombres = ["Ana", "Juan", "Pedro", "Camilo"];
$persona = "Camilo";
echo in_array($persona, $nombres) ? "Ya existe" : "No existe";
?>
</body>
</html>