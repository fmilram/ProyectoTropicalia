<?php
session_start();
require_once "../clases/Usuario.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if ($_POST) {
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $rol = $_POST["rol"];

    Usuario::crear($nombre, $apellidos, $email, $password, $rol);
    header("Location: usuarios_crud.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Crear usuario</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/form.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="form-container">
            <div class="form-card">
                <h1>Crear usuario</h1>
                <form method="post">
                    <label>Nombre:</label><br>
                    <input type="text" name="nombre" required><br>

                    <label>Apellidos:</label><br>
                    <input type="text" name="apellidos" required><br>

                    <label>Email:</label><br>
                    <input type="email" name="email" required><br>

                    <label>Contraseña:</label><br>
                    <input type="text" name="password" required><br>

                    <label>Rol:</label><br>
                    <select name="rol" required>
                        <option value="usuario">Usuario</option>
                        <option value="admin">Admin</option>
                    </select><br><br>

                    <button type="submit">Crear usuario</button>
                </form>
                <a href="usuarios_crud.php">Volver a lista</a>
            </div>
        </div>