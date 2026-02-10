<?php
class ItemFactura {
    private $producto;
    private $cantidad;

    public function __construct($producto, $cantidad) {
        $this->producto = $producto;
        $this->cantidad = $cantidad;
    }

    // Getters y Setters
    public function getProducto() { return $this->producto; }
    public function setProducto($producto) { $this->producto = $producto; }
    public function getCantidad() { return $this->cantidad; }
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; }

    public function calcularSubtotal() {
        return $this->producto->getPrecio() * $this->cantidad;
    }

    public function __toString() {
        return "Item: {$this->producto->__toString()} - Cantidad: {$this->cantidad} - Subtotal: {$this->calcularSubtotal()}€";
    }
}
?>