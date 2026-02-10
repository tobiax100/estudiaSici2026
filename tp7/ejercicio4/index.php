<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Figuras Geométricas</title>
    <link rel="stylesheet" href="../css/ejercicio4.css"> 
</head>
<body>
    <h1>Dibuja FiguraGeometrica</h1>

    <form method="post" action="ejercicio4.php">
        <h2>Triangulo</h2>
        <label>X:</label>
        <input type="number" name="triangulo_x" required>
        <label>Y:</label>
        <input type="number" name="triangulo_y" required>
        <label>Base:</label>
        <input type="number" name="base" required>
        <label>Altura:</label>
        <input type="number" name="altura" required>

        <h2>Rectangulo</h2>
        <label>X:</label>
        <input type="number" name="rectangulo_x" required>
        <label>Y:</label>
        <input type="number" name="rectangulo_y" required>
        <label>Ancho:</label>
        <input type="number" name="ancho" required>
        <label>Alto:</label>
        <input type="number" name="alto" required>

        <h2>circulo</h2>
        <label>X:</label>
        <input type="number" name="circulo_x" required>
        <label>Y:</label>
        <input type="number" name="circulo_y" required>
        <label>Radio:</label>
        <input class="btn-enviar" type="number" name="radio" required>
        <br><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>
