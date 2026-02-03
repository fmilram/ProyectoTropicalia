<?php
require_once "../clases/Usuario.php";

if ($_POST) {
    Usuario::registrar(
            $_POST["nombre"],
            $_POST["apellidos"],
            $_POST["email"],
            $_POST["password"]
    );
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/form.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>

        <div class="form-container">
            <div class="form-card">
                <h1>Registro</h1>
                <form method="post">
                    <input type="text" name="nombre" placeholder="Nombre" required>
                    <input type="text" name="apellidos" placeholder="Apellidos" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <button type="submit">Registrarse</button>
                </form>
                <a href="login.php">Ya tengo cuenta</a>
            </div>
        </div>

    </body>
</html>
