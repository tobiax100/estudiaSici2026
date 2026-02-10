<?php 

class Funcion{

    private int $id;
    private string $nombre;



    public function __construct(int $id,string $nombre)
    {
        $this->id = $id;
        $this->nombre = $nombre;
    }
    


    /**
     * Get the value of id
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @param int $id
     *
     * @return self
     */
    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }
}




?>