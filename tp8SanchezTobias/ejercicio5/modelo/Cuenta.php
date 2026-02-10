<?php
class Cuenta {
    private $numero;
    private $saldo;
    private $movimientos;

    public function __construct($numero, $saldoInicial = 0) {
        $this->numero = $numero;
        $this->saldo = $saldoInicial;
        $this->movimientos = [];
    }

    // Getters y Setters
    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }
    public function getSaldo() { return $this->saldo; }
    public function getMovimientos() { return $this->movimientos; }

    public function agregarMovimiento($movimiento) {
        $this->movimientos[] = $movimiento;
        if ($movimiento->getTipo() === 'credito') {
            $this->saldo += $movimiento->getMonto();
        } elseif ($movimiento->getTipo() === 'debito') {
            $this->saldo -= $movimiento->getMonto();
        }
    }

    public function calcularSaldo() {
        return $this->saldo;
    }

    public function __toString() {
        $output = "Cuenta: {$this->numero} - Saldo: {$this->saldo}€\nMovimientos:\n";
        foreach ($this->movimientos as $movimiento) {
            $output .= "- " . $movimiento->__toString() . "\n";
        }
        return $output;
    }
}
?>