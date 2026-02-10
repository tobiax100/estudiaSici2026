<?php 

require_once("Perfil.php");

class Usuario{
    private string $UserName;
    private Perfil $perfil;
    private string $Password;
    private string $nombre;
    private string $apellido;


    public function __construct(string $UserName,string $Password)
    {
        $this->perfil = new Perfil(0,"");
        $this->UserName=$UserName;
        $this->Password = $Password;
        // $this->nombre=$nombre;
        // $this->apellido=$apellido;
    }

    public function getPerfil():Perfil
    {
        return $this->perfil;
    }

    
    public function setPerfil(Perfil $perfil): self
    {
        $this->perfil = $perfil;

        return $this;
    }

    /**
     * Get the value of UserName
     *
     * @return string
     */
    public function getUserName(): string
    {
        return $this->UserName;
    }

    /**
     * Set the value of UserName
     *
     * @param string $UserName
     *
     * @return self
     */
    public function setUserName(string $UserName): self
    {
        $this->UserName = $UserName;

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
     * Get the value of apellido
     *
     * @return string
     */
    public function getApellido(): string
    {
        return $this->apellido;
    }

    /**
     * Set the value of apellido
     *
     * @param string $apellido
     *
     * @return self
     */
    public function setApellido(string $apellido): self
    {
        $this->apellido = $apellido;

        return $this;
    }

    /**
     * Get the value of Password
     *
     * @return string
     */
    public function getPassword(): string
    {
        return $this->Password;
    }

    /**
     * Set the value of Password
     *
     * @param string $Password
     *
     * @return self
     */
    public function setPassword(string $Password): self
    {
        $this->Password = $Password;

        return $this;
    }
}



?>