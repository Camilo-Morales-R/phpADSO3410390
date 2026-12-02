<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 date()</title>
</head>
<body>
<?php
date_default_timezone_set('America/Bogota');
echo date("d/m/Y") . "<br>";
echo date("Y-m-d H:i:s") . "<br>";
echo date("h:i A");
?>
</body>
</html>