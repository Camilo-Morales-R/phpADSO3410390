<?php
include 'Empleado.class.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleado = new Empleado();

    $empleado->inicializar(
        $_POST['nombre'] ?? '',
        (float) ($_POST['sueldo'] ?? 0),
        $_POST['email'] ?? '',
        $_POST['fecha_nacimiento'] ?? '',
        (float) ($_POST['peso'] ?? 0),
        (float) ($_POST['altura'] ?? 0)
    );
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Resultado Empleado</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
            .card { border: 1px solid #ccc; padding: 20px; border-radius: 6px; background: #f9f9f9; }
        </style>
    </head>
    <body>
        <div class="card">
            <?php
            $empleado->imprimirImpuestos();
            $empleado->verificarVotacion();
            ?>
            <br>
            <a href="index.php">Volver al formulario</a>
        </div>
    </body>
    </html>
    <?php
} else {
    header('Location: index.php');
    exit;
}