<?php 

class Prestamo {
    private string  $estado;
    private  DateTime $fecha;
    private  DateTime $fechaDevolucion;
    private  Socio $socio;
    private  Copia  $copia;
    private  Multa $multa;
    
    public function __construct($estado, $fecha, $fechaDevolucion, $socio, $copia) {
        $this->estado = $estado;
        $this->fecha = $fecha;
        $this->fechaDevolucion = $fechaDevolucion;
        $this->socio = $socio;
        $this->copia = $copia;
    }
    
    public function registroDevolucion() {
        $this->estado = "devuelto";
    }
    
    public function registrarMulta($diasRetraso, $fecha) {
        $this->multa = new Multa($diasRetraso, $fecha);
    }
    
    public function mostrarDatos() {
        echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";
        echo "<h4>Detalle del Prestamo</h4>";
        echo "<p><strong>Estado: </strong>{$this->estado}</p>";
        echo "<p><strong>Fecha prestamo: </strong> {$this->fecha->format('d-m-y')}</p>";
        echo "<p><strong>Fecha devolucion:</strong>{$this->fechaDevolucion->format('d-m-y')}</p>";
        $this->socio->mostrarDatos();
        $this->copia->mostrarDatos();
        
        if($this->multa){
              $this->multa->mostrarDatos();
        }
        echo "</div>";
    }
}


?>