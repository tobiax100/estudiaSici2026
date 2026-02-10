<?php 


class Libro{

    private int $año;
    private string $editorial;
    private string $nombreLibro;
    private string $tipoLibro;
    private Autor $autorLibro;


    public function __construct(int $año,string $editorial,string $nombreLibro,string $tipoLibro,Autor $autorLibro)
    {
        $this->año =$año;
        $this->editorial =$editorial;
        $this->nombreLibro =$nombreLibro;
        $this->tipoLibro =$tipoLibro;
        $this->autorLibro =$autorLibro;
    }


    public function getNombreLibro(): string
    {
        return $this->nombreLibro;
    }

    public function mostrarDatos(){
        echo "<p><strong> {$this->año}-{$this->editorial}-{$this->nombreLibro}-{$this->tipoLibro}</strong></p>";
        $this->autorLibro->mostrarDatos();
    }

}



?>