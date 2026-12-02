<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9 mb_strlen()</title>
</head>
<body>
<?php
$frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
echo mb_strlen($frase, 'UTF-8');
?>
</body>
</html>