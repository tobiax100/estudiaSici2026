<?php 

class Direccion{
    private string $calle;
    private int $numero;
    private string $ciudad;
    private string $codigoPostal;
    private string $pais;


    public function __construct(string $calle,int $numero,string $ciudad,string $codigoPostal,string $pais)
    {
        $this->calle =$calle;
        $this->numero = $numero;
        $this->ciudad =$ciudad;
        $this->codigoPostal=$codigoPostal;
        $this->pais = $pais;
    }


    public function mostrarDatos(){
              echo  "<h4>Direccion:</h4>";
              echo "<p>Calle:{$this->calle}</p>";
              echo "<p>Numero:{$this->numero}</p>";
              echo  "<p>Ciudad:{$this->ciudad}</p>";
              echo  "<p>Codigo Postal: {$this->codigoPostal}</p>";
              echo  "<p>Pais : {$this->pais}</p>";
        
    }

}



?>