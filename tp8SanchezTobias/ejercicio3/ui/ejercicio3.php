<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/formulario.css">
    <title>ejercicio 3</title>
</head>
<body>
    <h1>Registro de Estudiante y Profesor</h1>
    <form action="recuperarDatos.php" method="post">
        
    
        <div class="form-section">
            <h2>Datos del Estudiante</h2>
            <label>Nombre: <input type="text" name="nombreEstudiante" required></label>
            <label>Apellido: <input type="text" name="apellidoEstudiante" required></label>
            <label>DNI: <input type="number" name="dniEstudiante" required></label>
            <label>ID Estudiante: <input type="number" name="id_estudiante" required></label>
            <label>Carrera: <input type="text" name="carrera" required></label>
            
            <h3>Direccion del Estudiante</h3>
            <label>Calle: <input type="text" name="calleEstudiante" required></label>
            <label>Numero: <input type="number" name="numeroEstudiante" required></label>
            <label>Ciudad: <input type="text" name="ciudadEstudiante" required></label>
            <label>Codigo Postal: <input type="text" name="cpEstudiante" required></label>
            <label>Pais: <input type="text" name="paisEstudiante" required></label>
            
            <h3>Telefono del Estudiante</h3>
            <label>Tipo: 
                <select name="tipoTelEstudiante" required>
                    <option value="Celular">Celular</option>
                    <option value="Fijo">Fijo</option>
                </select>
            </label>
            <label>Codigo de area: <input type="text" name="codigoDeAreaEstudiante" required></label>
            <label>Numero: <input type="text" name="numeroTelEstudiante" required></label>
        </div>
     
        <div class="form-section">
            <h2>Datos del Profesor</h2>
            <label>Nombre: <input type="text" name="profesor_nombre" required></label>
            <label>Apellido: <input type="text" name="profesor_apellido" required></label>
            <label>DNI: <input type="number" name="profesor_dni" required></label>
            
            <h3>Direccion del Profesor</h3>
            <label>Calle: <input type="text" name="profesor_calle" required></label>
            <label>Numero: <input type="number" name="profesor_numero" required></label>
            <label>Ciudad: <input type="text" name="profesor_ciudad" required></label>
            <label>Código Postal: <input type="text" name="profesor_cp" required>
        </label>
            <label>Pais: <input type="text" name="profesor_pais" required></label>
            
            <h3>Telefono del Profesor</h3>
            <label>Tipo: 
                <select name="profesor_tipo" required>
                    <option value="Celular">Celular</option>
                    <option value="Fijo">Fijo</option>
                </select>
            </label>
            <label>Código de area: <input type="text" name="profesor_codigo_area" required></label>
            <label>Número: <input type="text" name="profesor_numeroTel" required></label>
        </div>
      
        <div class="form-section">
            <h2>Asignatura</h2>
            <label>Nombre: <input type="text" name="asignatura_nombre" required></label>
            <label>Descripción: <input type="text" name="asignatura_descripcion" required></input></label><br>
        </div>
        
        <button type="submit">Enviar Datos</button>
    </form>
</body>
</html>