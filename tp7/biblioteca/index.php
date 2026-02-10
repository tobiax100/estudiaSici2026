<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/biblioteca.css">
    <title>biblioteca</title>
</head>
<body>

<h1>Biblioteca</h1>
    <form method="post" action="datosBiblioteca.php">
        <label>Biblioteca:</label>
        <input type="text" name="biblioteca" required>
        <h2>libro 1:</h2>
        <label>Titulo:</label>
        <input type="text" name="titulo" required>
        <label>Autor:</label>
        <input type="text" name="autor" required>
        <label>Año publicacion:</label>
        <input type="text" name="añoPub" required>
        <label>Editorial:</label>
        <input type="text" name="editorial" required>
        <label>reBibliografia:</label>
        <input type="text" name="reBibliografia" required>

        <h2>libro 2:</h2>
        <label>Titulo:</label>
        <input type="text" name="titulo2" required>
        <label>Autor:</label>
        <input type="text" name="autor2" required>
        <label>Año publicacion:</label>
        <input type="text" name="añoPub2" required>
        <label>Editorial:</label>
        <input type="text" name="editorial2" required>
        <label>reBibliografia:</label>
        <input type="text" name="reBibliografia2" required>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>