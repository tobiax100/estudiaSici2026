<?php
class Factura {
    private $numero;
    private $fecha;
    private $cliente;
    private $items;

    public function __construct($numero, $fecha, $cliente) {
        $this->numero = $numero;
        $this->fecha = $fecha;
        $this->cliente = $cliente;
        $this->items = [];
    }

    // Getters y Setters
    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }
    public function getFecha() { return $this->fecha; }
    public function setFecha($fecha) { $this->fecha = $fecha; }
    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente) { $this->cliente = $cliente; }
    public function getItems() { return $this->items; }

    public function agregarItem($item) {
        $this->items[] = $item;
    }

    public function calcularTotal() {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->calcularSubtotal();
        }
        return $total;
    }

    public function __toString() {
        $output = "Factura: {$this->numero} (Fecha: {$this->fecha})\n{$this->cliente->__toString()}\nItems:\n";
        foreach ($this->items as $item) {
            $output .= "- " . $item->__toString() . "\n";
        }
        $output .= "Total: {$this->calcularTotal()}€\n";
        return $output;
    }
}
?>