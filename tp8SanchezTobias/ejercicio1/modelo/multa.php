<?php

class Multa {
    private int $diasRetraso;
    private DateTime $fecha;
    
    public function __construct(int $diasRetraso,DateTime $fecha){
        $this->diasRetraso =$diasRetraso;
        $this->fecha =$fecha;
    }
    
    public function mostrarDatos() {
        echo "<p style='color:red;'><strong>Multa:</strong> {$this->diasRetraso} días de retraso (Fecha: {$this->fecha->format('d-m-y')})</p>";
    }
}
?>