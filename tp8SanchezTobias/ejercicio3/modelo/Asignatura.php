<?php 

class Asignatura{
    private string $nombre;
    private string $descripcion;

    public function __construct(string $nombre,string $descripcion)
    {
        $this->nombre=$nombre;

        $this->descripcion=$descripcion;
    }

    public function mostrarDatos(){
        echo "<h3>Asignatura</h3>";
        echo "<p>Nombre: {$this->nombre}</p>";
        echo "<p>Descripción: {$this->descripcion}</p>";
    }

}


?>