<?php
require_once 'Vehiculo.php';

class Moto extends Vehiculo {
    private $cilindrada;

    public function __construct($matricula, $cilindrada) {
        parent::__construct($matricula, 'Moto');
        $this->cilindrada = $cilindrada;
    }

    
    public function getCilindrada() { return $this->cilindrada; }
    public function setCilindrada($cilindrada) { $this->cilindrada = $cilindrada; }

    public function calcularTarifa() {
        return 10; // Tarifa fija 
    }

    public function __toString() {
        return parent::__toString() . " - Cilindrada: {$this->cilindrada}cc - Tarifa: {$this->calcularTarifa()}€";
    }
}
?>s