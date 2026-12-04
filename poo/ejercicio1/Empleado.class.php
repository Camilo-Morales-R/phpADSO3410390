<?php

class Empleado {
    private string $nombre;
    private float $sueldo;
    private string $email;
    private string $fechaNacimiento;
    private float $peso;
    private float $altura;

    public function inicializar(
        string $nombre,
        float $sueldo,
        string $email,
        string $fechaNacimiento,
        float $peso,
        float $altura
    ): void {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    private function debePagarImpuestos(float $sueldo): bool {
        return $sueldo > 2000000;
    }

    public function imprimirImpuestos(): void {
        echo "<h3>Información del Empleado</h3>";
        echo "<p><strong>Nombre:</strong> " . htmlspecialchars($this->nombre) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($this->email) . "</p>";
        echo "<p><strong>Sueldo:</strong> $" . number_format($this->sueldo, 0, ',', '.') . "</p>";
        echo "<p><strong>Peso:</strong> {$this->peso} kg | <strong>Altura:</strong> {$this->altura} m</p>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "<p><strong>Impuestos:</strong> Debe pagar impuestos (sueldo superior a $2.000.000).</p>";
        } else {
            echo "<p><strong>Impuestos:</strong> No debe pagar impuestos.</p>";
        }
    }

    public function verificarVotacion(): void {
        $fechaNac = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fechaNac)->y;

        echo "<p><strong>Edad:</strong> {$edad} años</p>";
        if ($edad >= 18) {
            echo "<p><strong>Estado electoral:</strong> Puede votar.</p>";
        } else {
            echo "<p><strong>Estado electoral:</strong> No puede votar (es menor de edad).</p>";
        }
    }
}