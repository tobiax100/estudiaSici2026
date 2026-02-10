<?php 
require_once 'Persona.php';

class Estudiante extends Persona {
    private int $idEstudiante;
    private string $carrera;

   public function __construct(string $nombre, string $apellido, int $dni, Direccion $direccion, Telefono $telefono, int $idEstudiante, string $carrera) {
        parent::__construct($nombre, $apellido, $dni, $direccion, $telefono);
        $this->idEstudiante = $idEstudiante;
        $this->carrera = $carrera;
    }


    public function mostrarDatos()
    {
        parent::mostrarDatos();
        echo "<h4>Datos del Estudiante</h4>";
        echo "<p>ID estudiante: {$this->idEstudiante}</p>";
        echo "<p>Carrera:{$this->carrera}</p>";
    }
}

?>