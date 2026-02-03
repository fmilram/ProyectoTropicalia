<?php
session_start();
require_once "../clases/Usuario.php";

if ($_POST) {
    $usuario = Usuario::login($_POST["email"], $_POST["password"]);

    if ($usuario) {
        $_SESSION["usuario"] = $usuario;
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/form.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>
        <div class="form-container">
            <div class="form-card">
                <h1>Login</h1>

                <form method="post">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <button type="submit">Entrar</button>
                </form>

                <a href="registro.php">Crear cuenta</a>
            </div>
        </div>
    </body>
</html>
