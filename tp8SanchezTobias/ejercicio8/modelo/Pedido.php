<?php
class Pedido {
    private $numero;
    private $pizzas;

    public function __construct($numero) {
        $this->numero = $numero;
        $this->pizzas = [];
    }

    // Getters y Setters
    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }
    public function getPizzas() { return $this->pizzas; }

    public function agregarPizza($pizza) {
        $this->pizzas[] = $pizza;
    }

    public function calcularTotal() {
        $total = 0;
        foreach ($this->pizzas as $pizza) {
            $total += $pizza->calcularPrecio();
        }
        return $total;
    }

    public function __toString() {
        $output = "Pedido: {$this->numero} - Total: {$this->calcularTotal()}€\nPizzas:\n";
        foreach ($this->pizzas as $pizza) {
            $output .= $pizza->__toString() . "\n";
        }
        return $output;
    }
}
?>