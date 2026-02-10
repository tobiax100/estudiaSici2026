<?php 
require_once 'Direccion.php';
require_once 'Telefono.php';
class Persona {

    private string $nombre;
    private string $apellido;
    private int $dni;
    private Direccion $direccion;
    private Telefono $telefono;


    public function __construct(string $nombre,string $apellido,int $dni,Direccion $direccion,Telefono $telefono)
    {
        $this->nombre = $nombre;
        $this->apellido =$apellido;
        $this->dni = $dni;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
    }

    public function mostrarDatos(){
        echo '<div class="data-group">';
        echo '<h3>Datos Personales</h3>';
        echo '<p><strong>Nombre:</strong> ' . htmlspecialchars($this->nombre) . '</p>';
        echo '<p><strong>Apellido:</strong> ' . htmlspecialchars($this->apellido) . '</p>';
        echo '<p><strong>DNI:</strong> ' . htmlspecialchars($this->dni) . '</p>';
        $this->direccion->mostrarDatos();
        $this->telefono->mostrarDatos();
       
    }



}




?>