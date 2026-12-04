<?php
require_once 'Cuenta.class.php';
session_start();

// Inicializar el vector de cuentas en la sesión si no existe
if (!isset($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}

$mensaje = "";
$tipoMensaje = "ok";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // 1. Crear nueva cuenta y guardarla en el vector de sesión
    if ($accion === 'crear_cuenta') {
        $numero  = trim($_POST['numero_cuenta'] ?? '');
        $titular = trim($_POST['nombre_titular'] ?? '');
        $saldo   = (float) ($_POST['saldo_inicial'] ?? 0);
        $tipo    = $_POST['tipo_cuenta'] ?? 'Ahorros';

        if (isset($_SESSION['cuentas'][$numero])) {
            $mensaje = "Error: Ya existe una cuenta con el número {$numero}.";
            $tipoMensaje = "error";
        } elseif ($numero !== '' && $titular !== '' && $saldo >= 0) {
            $_SESSION['cuentas'][$numero] = new Cuenta($numero, $titular, $saldo, $tipo);
            $mensaje = "Cuenta {$numero} a nombre de {$titular} creada correctamente.";
        }
    }

    // 2. Operaciones sobre cuentas existentes
    if ($accion === 'operar') {
        $numOrigen = $_POST['cuenta_origen'] ?? '';
        $operacion = $_POST['tipo_operacion'] ?? '';
        $monto     = (float) ($_POST['monto'] ?? 0);

        if (!isset($_SESSION['cuentas'][$numOrigen])) {
            $mensaje = "Debe seleccionar una cuenta válida.";
            $tipoMensaje = "error";
        } else {
            /** @var Cuenta $cuentaOrigen */
            $cuentaOrigen = $_SESSION['cuentas'][$numOrigen];

            switch ($operacion) {
                case 'ingresar':
                    $mensaje = $cuentaOrigen->ingresarDinero($monto);
                    break;
                case 'retirar':
                    $mensaje = $cuentaOrigen->retirarDinero($monto);
                    break;
                case 'factura':
                    $concepto = trim($_POST['concepto_factura'] ?? 'Factura general');
                    $mensaje = $cuentaOrigen->pagarFactura($concepto, $monto);
                    break;
                case 'transferir':
                    $numDestino = $_POST['cuenta_destino'] ?? '';
                    if ($numOrigen === $numDestino) {
                        $mensaje = "No puede transferir dinero a la misma cuenta.";
                        $tipoMensaje = "error";
                    } elseif (!isset($_SESSION['cuentas'][$numDestino])) {
                        $mensaje = "La cuenta de destino seleccionada no existe.";
                        $tipoMensaje = "error";
                    } else {
                        $cuentaDestino = $_SESSION['cuentas'][$numDestino];
                        $mensaje = $cuentaOrigen->transferirSaldo($cuentaDestino, $monto);
                    }
                    break;
            }
        }
    }

    // 3. Reiniciar sesión
    if ($accion === 'limpiar') {
        $_SESSION['cuentas'] = [];
        $mensaje = "Se han eliminado todas las cuentas de la sesión.";
    }
}

$cuentas = $_SESSION['cuentas'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Banco en Sesión - PHP POO</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 25px auto; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .box { border: 1px solid #ccc; padding: 18px; border-radius: 8px; background: #fafafa; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, button { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { background: #0056b3; color: white; border: none; cursor: pointer; margin-top: 14px; }
        button.danger { background: #b30000; }
        .msg-ok { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .msg-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #0056b3; color: white; }
    </style>
</head>
<body>
    <h2>Sistema Bancario con Sesiones</h2>

    <?php if ($mensaje): ?>
        <div class="<?= $tipoMensaje === 'ok' ? 'msg-ok' : 'msg-error' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="grid">
        <!-- Formulario Crear Cuenta -->
        <div class="box">
            <h3>1. Registrar Nueva Cuenta</h3>
            <form method="POST">
                <input type="hidden" name="accion" value="crear_cuenta">

                <label>Número de Cuenta:</label>
                <input type="text" name="numero_cuenta" placeholder="Ej: 3001" required>

                <label>Nombre del Titular:</label>
                <input type="text" name="nombre_titular" placeholder="Ej: Camilo Morales" required>

                <label>Tipo de Cuenta:</label>
                <select name="tipo_cuenta">
                    <option value="Ahorros">Ahorros</option>
                    <option value="Corriente">Corriente</option>
                </select>

                <label>Saldo Inicial ($):</label>
                <input type="number" name="saldo_inicial" min="0" step="100" value="0" required>

                <button type="submit">Crear Cuenta</button>
            </form>
        </div>

        <!-- Formulario Realizar Transacciones -->
        <div class="box">
            <h3>2. Realizar Transacción</h3>
            <?php if (empty($cuentas)): ?>
                <p>Cree al menos una cuenta para comenzar a operar.</p>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="accion" value="operar">

                    <label>Cuenta Origen:</label>
                    <select name="cuenta_origen" required>
                        <?php foreach ($cuentas as $c): ?>
                            <option value="<?= htmlspecialchars($c->getNumeroCuenta()) ?>">
                                <?= htmlspecialchars($c->getNumeroCuenta() . " - " . $c->getNombreTitular() . " ($" . number_format($c->getSaldo(), 0, ',', '.') . ")") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Operación:</label>
                    <select name="tipo_operacion" id="tipo_operacion" onchange="toggleCampos()">
                        <option value="ingresar">Ingresar dinero</option>
                        <option value="retirar">Retirar dinero</option>
                        <option value="factura">Pagar factura</option>
                        <option value="transferir">Transferir a otra cuenta</option>
                    </select>

                    <div id="campo_factura" style="display:none;">
                        <label>Nombre de la Factura / Servicio:</label>
                        <input type="text" name="concepto_factura" placeholder="Ej: Energía CHEC, Agua, Internet">
                    </div>

                    <div id="campo_destino" style="display:none;">
                        <label>Cuenta Destino (para transferencia):</label>
                        <select name="cuenta_destino">
                            <?php foreach ($cuentas as $c): ?>
                                <option value="<?= htmlspecialchars($c->getNumeroCuenta()) ?>">
                                    <?= htmlspecialchars($c->getNumeroCuenta() . " - " . $c->getNombreTitular()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <label>Monto ($):</label>
                    <input type="number" name="monto" min="1" step="100" required>

                    <button type="submit">Ejecutar Transacción</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabla de cuentas registradas en sesión -->
    <h3>Cuentas Registradas (Saldos Reales en Sesión)</h3>
    <?php if (empty($cuentas)): ?>
        <p>No hay cuentas registradas actualmente.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Número de Cuenta</th>
                    <th>Titular</th>
                    <th>Tipo</th>
                    <th>Saldo Actual</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cuentas as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c->getNumeroCuenta()) ?></td>
                        <td><?= htmlspecialchars($c->getNombreTitular()) ?></td>
                        <td><?= htmlspecialchars($c->getTipoCuenta()) ?></td>
                        <td><strong>$<?= number_format($c->getSaldo(), 0, ',', '.') ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <form method="POST" style="max-width: 220px;">
            <input type="hidden" name="accion" value="limpiar">
            <button type="submit" class="danger">Borrar Cuentas de Sesión</button>
        </form>
    <?php endif; ?>

    <script>
        function toggleCampos() {
            const op = document.getElementById('tipo_operacion').value;
            document.getElementById('campo_factura').style.display = (op === 'factura') ? 'block' : 'none';
            document.getElementById('campo_destino').style.display = (op === 'transferir') ? 'block' : 'none';
        }
    </script>
</body>
</html>