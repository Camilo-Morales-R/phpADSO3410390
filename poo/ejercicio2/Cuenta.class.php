<?php

class Cuenta {
    private string $numeroCuenta;
    private string $nombreTitular;
    private float $saldo;
    private string $tipoCuenta;

    public function __construct(string $numeroCuenta, string $nombreTitular, float $saldo, string $tipoCuenta) {
        $this->numeroCuenta = $numeroCuenta;
        $this->nombreTitular = $nombreTitular;
        $this->saldo = $saldo;
        $this->tipoCuenta = $tipoCuenta;
    }

    public function getNumeroCuenta(): string { return $this->numeroCuenta; }
    public function getNombreTitular(): string { return $this->nombreTitular; }
    public function getSaldo(): float { return $this->saldo; }
    public function getTipoCuenta(): string { return $this->tipoCuenta; }

    public function ingresarDinero(float $monto): string {
        if ($monto <= 0) {
            return "El monto a ingresar debe ser mayor a $0.";
        }
        $this->saldo += $monto;
        return "Consignación exitosa de $" . number_format($monto, 0, ',', '.') . ". Nuevo saldo: $" . number_format($this->saldo, 0, ',', '.');
    }

    public function retirarDinero(float $monto): string {
        if ($monto <= 0) {
            return "El monto a retirar debe ser mayor a $0.";
        }
        if ($monto > $this->saldo) {
            return "Fondos insuficientes para retirar $" . number_format($monto, 0, ',', '.') . ".";
        }
        $this->saldo -= $monto;
        return "Retiro exitoso de $" . number_format($monto, 0, ',', '.') . ". Nuevo saldo: $" . number_format($this->saldo, 0, ',', '.');
    }

    public function pagarFactura(string $nombreFactura, float $monto): string {
        if ($monto <= 0) {
            return "El valor de la factura debe ser mayor a $0.";
        }
        if ($monto > $this->saldo) {
            return "Saldo insuficiente para pagar la factura '{$nombreFactura}'.";
        }
        $this->saldo -= $monto;
        return "Factura '{$nombreFactura}' pagada por $" . number_format($monto, 0, ',', '.') . ". Nuevo saldo: $" . number_format($this->saldo, 0, ',', '.');
    }

    public function transferirSaldo(Cuenta $cuentaDestino, float $monto): string {
        if ($monto <= 0) {
            return "El monto a transferir debe ser mayor a $0.";
        }
        if ($monto > $this->saldo) {
            return "Fondos insuficientes para transferir a " . $cuentaDestino->getNombreTitular() . ".";
        }
        $this->saldo -= $monto;
        $cuentaDestino->ingresarDinero($monto);
        return "Transferencia exitosa de $" . number_format($monto, 0, ',', '.') . " a {$cuentaDestino->getNombreTitular()} (Cuenta: {$cuentaDestino->getNumeroCuenta()}).";
    }
}