<?php
class EstacionPeaje {
    private $nombre;
    private $totalAcumulado;
    private $vehiculos;

    public function __construct($nombre) {
        $this->nombre = $nombre;
        $this->totalAcumulado = 0;
        $this->vehiculos = [];
    }

    // Getters y Setters
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getTotalAcumulado() { return $this->totalAcumulado; }
    public function getVehiculos() { return $this->vehiculos; }

    public function registrarPaso($vehiculo) {
        $this->vehiculos[] = $vehiculo;
        $this->totalAcumulado += $vehiculo->calcularTarifa();
    }

    public function __toString() {
        $output = "Estación de Peaje: {$this->nombre} - Total Acumulado: {$this->totalAcumulado}€\nVehículos:\n";
        foreach ($this->vehiculos as $vehiculo) {
            $output .= "- " . $vehiculo->__toString() . "\n";
        }
        return $output;
    }
}
?>