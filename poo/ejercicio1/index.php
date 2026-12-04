<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Empleado</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 18px; padding: 10px 15px; background: #0056b3; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Datos del Empleado</h2>
    <form action="procesardatos.php" method="POST">
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="sueldo">Sueldo ($):</label>
        <input type="number" id="sueldo" name="sueldo" step="0.01" min="0" required>

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>

        <label for="peso">Peso (kg):</label>
        <input type="number" id="peso" name="peso" step="0.1" min="1" required>

        <label for="altura">Altura (m):</label>
        <input type="number" id="altura" name="altura" step="0.01" min="0.5" placeholder="Ej: 1.70" required>

        <button type="submit">Procesar Datos</button>
    </form>
</body>
</html>