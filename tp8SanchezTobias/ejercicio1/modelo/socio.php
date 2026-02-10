<?php 

class Socio{

    private string $nombre;
    private int $id_socio;


    public function __construct(string $nombre,int $id_socio)
    {
        $this->nombre=$nombre;
        $this->id_socio=$id_socio;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getIdSocio(): int
    {
        return $this->id_socio;
    }
    
    public function mostrarDatos(){
        echo"<p>Socio:{$this->nombre}</p>";
        echo "<p>ID : {$this->id_socio}</p>";
    } 

    
}



?> 