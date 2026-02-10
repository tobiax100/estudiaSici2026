<?php
class Cliente {
    private $nombre;
    private $dni;
    private $cuenta;

    public function __construct($nombre, $dni, $cuenta) {
        $this->nombre = $nombre;
        $this->dni = $dni;
        $this->cuenta = $cuenta;
    }

    // Getters y Setters
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDni() { return $this->dni; }
    public function setDni($dni) { $this->dni = $dni; }
    public function getCuenta() { return $this->cuenta; }
    public function setCuenta($cuenta) { $this->cuenta = $cuenta; }

    public function __toString() {
        return "Cliente: {$this->nombre} (DNI: {$this->dni})\n" . $this->cuenta->__toString();
    }
}
?>