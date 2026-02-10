<?php
class Cliente {
    private $nombre;
    private $dni;
    private $email;

    public function __construct($nombre, $dni, $email) {
        $this->nombre = $nombre;
        $this->dni = $dni;
        $this->email = $email;
    }

    // Getters y Setters
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getDni() { return $this->dni; }
    public function setDni($dni) { $this->dni = $dni; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function __toString() {
        return "Cliente: {$this->nombre} (DNI: {$this->dni}, Email: {$this->email})";
    }
}
?>