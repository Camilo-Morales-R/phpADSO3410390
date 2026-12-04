<?php
require_once 'Cuenta.class.php';

// Cuentas de ejemplo inicializadas en cada carga
$cuentaPrincipal = new Cuenta("1001-2026", "Camilo Morales", 1500000, "Ahorros");
$cuentaDestino   = new Cuenta("2002-2026", "Mateo Pescador", 500000, "Corriente");
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $monto  = (float) ($_POST['monto'] ?? 0);

    switch ($accion) {
        case 'ingresar':
            $mensaje = $cuentaPrincipal->ingresarDinero($monto);
            break;
        case 'retirar':
            $mensaje = $cuentaPrincipal->retirarDinero($monto);
            break;
        case 'factura':
            $factura = trim($_POST['factura'] ?? 'Servicio Público');
            $mensaje = $cuentaPrincipal->pagarFactura($factura, $monto);
            break;
        case 'transferir':
            $mensaje = $cuentaPrincipal->transferirSaldo($cuentaDestino, $monto);
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Cuenta Bancaria</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 30px auto; }
        .info { background: #eef4ff; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .msg { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; }
        form { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 6px; }
        input, button { padding: 8px; margin-top: 5px; }
    </style>
</head>
<body>
    <h2>Cajero / Operaciones de Cuenta</h2>

    <div class="info">
        <p><strong>Titular:</strong> <?= $cuentaPrincipal->getNombreTitular() ?> | <strong>Cuenta:</strong> <?= $cuentaPrincipal->getNumeroCuenta() ?> (<?= $cuentaPrincipal->getTipoCuenta() ?>)</p>
        <p><strong>Saldo actual:</strong> $<?= number_format($cuentaPrincipal->getSaldo(), 0, ',', '.') ?></p>
        <hr>
        <p><small><strong>Cuenta destino disponible:</strong> <?= $cuentaDestino->getNombreTitular() ?> (<?= $cuentaDestino->getNumeroCuenta() ?>) - Saldo: $<?= number_format($cuentaDestino->getSaldo(), 0, ',', '.') ?></small></p>
    </div>

    <?php if ($mensaje): ?>
        <div class="msg"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="POST">
        <strong>1. Ingresar Dinero</strong><br>
        <input type="hidden" name="accion" value="ingresar">
        <input type="number" name="monto" placeholder="Monto a ingresar" min="1" required>
        <button type="submit">Ingresar</button>
    </form>

    <form method="POST">
        <strong>2. Retirar Dinero</strong><br>
        <input type="hidden" name="accion" value="retirar">
        <input type="number" name="monto" placeholder="Monto a retirar" min="1" required>
        <button type="submit">Retirar</button>
    </form>

    <form method="POST">
        <strong>3. Pagar Factura</strong><br>
        <input type="hidden" name="accion" value="factura">
        <input type="text" name="factura" placeholder="Concepto (Ej: Luz, Internet)" required>
        <input type="number" name="monto" placeholder="Valor factura" min="1" required>
        <button type="submit">Pagar Factura</button>
    </form>

    <form method="POST">
        <strong>4. Transferir a <?= $cuentaDestino->getNombreTitular() ?></strong><br>
        <input type="hidden" name="accion" value="transferir">
        <input type="number" name="monto" placeholder="Monto a transferir" min="1" required>
        <button type="submit">Transferir</button>
    </form>
</body>
</html>