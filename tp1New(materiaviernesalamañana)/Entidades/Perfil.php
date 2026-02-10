<?php 


class Perfil{
    private int $id;
    private string $nombre;
    private array $paginasPermitidas =[];
    

    public function __construct($id,$nombre)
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

    /**
     * Get the value of nombre
     *
     * @return string
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     *
     * @param string $nombre
     *
     * @return self
     */
    public function setNombre(string $nombre): self
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of paginasPermitidas
     *
     * @return array
     */
    public function getPaginasPermitidas(): array
    {
        return $this->paginasPermitidas;
    }

    /**
     * Set the value of paginasPermitidas
     *
     * @param array $paginasPermitidas
     *
     * @return self
     */
    public function setPaginasPermitidas(array $paginasPermitidas): self
    {
        $this->paginasPermitidas = $paginasPermitidas;

        return $this;
    }


    public function verifAccesoPag(string $pagina):bool{
        return in_array($pagina,$this->paginasPermitidas);
    }
}


?>