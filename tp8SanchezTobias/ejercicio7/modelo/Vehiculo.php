<?php
class Vehiculo {
    protected $matricula;
    protected $tipo;

    public function __construct($matricula, $tipo) {
        $this->matricula = $matricula;
        $this->tipo = $tipo;
    }

    // Getters y Setters
    public function getMatricula() { return $this->matricula; }
    public function setMatricula($matricula) { $this->matricula = $matricula; }
    public function getTipo() { return $this->tipo; }
    public function setTipo($tipo) { $this->tipo = $tipo; }

    public function __toString() {
        return "Vehículo: {$this->tipo} - Matrícula: {$this->matricula}";
    }
}
?>