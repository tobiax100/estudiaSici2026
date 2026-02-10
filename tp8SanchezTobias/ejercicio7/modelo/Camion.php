<?php
require_once 'Vehiculo.php';

class Camion extends Vehiculo {
    private $ejes;

    public function __construct($matricula, $ejes) {
        parent::__construct($matricula, 'Camion');
        $this->ejes = $ejes;
    }

    // Getters y Setters
    public function getEjes() { return $this->ejes; }
    public function setEjes($ejes) { $this->ejes = $ejes; }

    public function calcularTarifa() {
        return 50 + ($this->ejes * 10); // Ejemplo: base 50 + 10 por eje
    }

    public function __toString() {
        return parent::__toString() . " - Ejes: {$this->ejes} - Tarifa: {$this->calcularTarifa()}€";
    }
}
?>