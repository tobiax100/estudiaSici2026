<?php
require_once 'Vehiculo.php';

class Auto extends Vehiculo {
    private $puertas;

    public function __construct($matricula, $puertas) {
        parent::__construct($matricula, 'Auto');
        $this->puertas = $puertas;
    }

    // Getters y Setters
    public function getPuertas() { return $this->puertas; }
    public function setPuertas($puertas) { $this->puertas = $puertas; }

    public function calcularTarifa() {
        return 20; // Tarifa fija para auto
    }

    public function __toString() {
        return parent::__toString() . " - Puertas: {$this->puertas} - Tarifa: {$this->calcularTarifa()}€";
    }
}
?>