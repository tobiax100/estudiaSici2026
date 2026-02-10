<?php 

require_once(__DIR__."/DAL/UsuarioDAL.php");
require_once("HelperSession.php");

if($_POST){
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $usuarioDAL = new UsuarioDAL();
    
    $usuarioAutenticado = $usuarioDAL->AuthUsuario($usuario,$password);

    if ($usuarioAutenticado) {
        HelperSession::iniciarSesion($usuarioAutenticado);
        header("Location: ui/home.php");
    } else {
        echo "Credenciales erroneas... <a href='ui/login.php'>intenta nuevamente</a>";
    }
    
}

?>