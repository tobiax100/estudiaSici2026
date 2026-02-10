<?php 

class Copia{

    private string $estado;
    private int $id_copia;
   

    public function __construct(string $estado,int $id_copia)
    {
        $this->estado=$estado;
        $this->id_copia=$id_copia;
    }


    public function mostrarDatos(){
        echo "<p><strong>Copia ID : {$this->id_copia}-ESTADO: {$this->estado}</strong></p>";
    }

}



?>