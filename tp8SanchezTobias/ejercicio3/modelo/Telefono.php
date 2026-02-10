<?php 

class Telefono{
    private string $tipo;
    private string $codigoArea;
    private int $numero;


    public function __construct(string $tipo,string $codigoArea,int $numero)
    {
        $this->tipo =$tipo;
        $this->codigoArea = $codigoArea;
        $this->numero =$numero;
    }


    public function mostrarDatos(){
            echo   "<h4>Teléfono</h4>";
            echo   "<p>Tipo: {$this->tipo}</p>";
            echo   "<p>Codigo de Area:{$this->codigoArea}</p>";
            echo  "<p>Numero: {$this->numero}</p>";
        
    }
}


?>