<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/login.css">
    <title>Iniciar Sesion</title>
</head>
<body>
   <div class="wrapper">
            <form action="../validarLogin.php" method="POST">
                <h1>Iniciar Sesion</h1>
                <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <p style="color: #ff4d4d;background-color: #ffe6e6;border: 1px solid #ff4d4d; border-radius: 8px;padding: 10px;margin-bottom: 15px;text-align: center;font-weight: 500;">Usuario o contraseña incorrectos, intentelo nuevamente.</p>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="usuario" placeholder="Ingrese su nombre de usuario" required>
                    <i class="bx bx-user"></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Ingrese su contraseña" required>
                    <i class="bx bx-lock-alt"></i>
                </div>
                <input class="btn" type="submit" value="Iniciar Sesion">
            </form>
        </div>
</body>
</html>