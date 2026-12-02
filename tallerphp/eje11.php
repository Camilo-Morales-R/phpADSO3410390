<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11 str_replace()</title>
</head>
<body>
<?php
$frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
echo str_replace(['a','e','i','o','u','á','é','í','ó','ú'], ['A','E','I','O','U','Á','É','Í','Ó','Ú'], $frase);
?>
</body>
</html>