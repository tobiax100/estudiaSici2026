<?php
require_once("../HelperSession.php");

session_start();

if (!isset($_SESSION["Usuario"])) {
    header("Location: login.php");
    exit();
}

$usuario = HelperSession::getUsuarioLog();

$paginasPermitidas = $usuario->getPerfil()->getPaginasPermitidas();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Principal</title>
</head>
<body>
    <h2>Usuario logueado, <?php echo $usuario->getUserName(); ?></h2>
    <h3>Paginas disponibles:</h3>
    <ul>
        <?php foreach ($paginasPermitidas as $pagina): ?>
            <li><a href="../paginas/<?php echo $pagina; ?>"><?php echo $pagina; ?></a></li>
        <?php endforeach; ?>
    </ul>
    <br>
    <a href="logout.php">Cerrar Sesion</a>
</body>
</html>