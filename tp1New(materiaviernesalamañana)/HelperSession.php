<?php 

require_once(__DIR__."/Entidades/Usuario.php");
require_once(__DIR__."/Entidades/Perfil.php");

class HelperSession{
    public static function verificaAutorizacion(string $pagina){

        session_start();
        $usuarioAutorizado = false;

        if (empty($_SESSION["Usuario"])){
            header("Location: /ui/login.php");
            exit();
        }else{
            $usuario = unserialize($_SESSION['Usuario']);
            $paginasPermitidas = $usuario->getPerfil()->getPaginasPermitidas();

            $usuarioAutorizado = in_array($pagina,$paginasPermitidas);
        }

        if(!$usuarioAutorizado){
            header("Location: accesoDenegado.html");
            exit();
        }
    }

     public static function iniciarSesion(Usuario $usuario): void
    {
        session_start();
        $_SESSION["Usuario"] = serialize($usuario);
    }


    public static function getUsuarioLog():?Usuario
    {
        if (isset($_SESSION["Usuario"])) {

            return unserialize($_SESSION["Usuario"]);
        }
                return null;
    }



}


?>