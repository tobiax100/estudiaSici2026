<?php 

require_once 'Persona.php';
require_once 'Asignatura.php';


class Profesor extends Persona{
    private Asignatura $asignatura;
    
   public function __construct(string $nombre, string $apellido, int $dni, Direccion $direccion, Telefono $telefono,Asignatura $asignatura) {
        parent::__construct($nombre, $apellido, $dni, $direccion, $telefono);
        $this->asignatura=$asignatura;
    }

    public function mostrarDatos()
    {
        parent::mostrarDatos();
        echo "<h4>Datos de Profesor</h4>";
        $this->asignatura->mostrarDatos();
        
    }
} 


?>