<?php
class Pizza {
    private $nombre;
    private $ingredientes;

    public function __construct($nombre) {
        $this->nombre = $nombre;
        $this->ingredientes = [];
    }

    // Getters y Setters
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getIngredientes() { return $this->ingredientes; }

    public function agregarIngrediente($ingrediente) {
        $this->ingredientes[] = $ingrediente;
    }

    public function calcularPrecio() {
        $total = 0;
        foreach ($this->ingredientes as $ingrediente) {
            $total += $ingrediente->getPrecio();
        }
        return $total;
    }

    public function __toString() {
        $output = "Pizza: {$this->nombre} - Precio: {$this->calcularPrecio()}€\nIngredientes:\n";
        foreach ($this->ingredientes as $ingrediente) {
            $output .= "- " . $ingrediente->__toString() . "\n";
        }
        return $output;
    }
}
?>