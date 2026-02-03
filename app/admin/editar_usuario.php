<?php
session_start();
require_once "../clases/Usuario.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: usuarios_crud.php");
    exit;
}

$usuario = Usuario::obtenerPorId($_GET["id"]);
if (!$usuario) {
    header("Location: usuarios_crud.php");
    exit;
}

if ($_POST) {
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $email = $_POST["email"];
    $rol = $_POST["rol"];
    $password = $_POST["password"] ?: null;

    Usuario::actualizar($usuario["id_usuario"], $nombre, $apellidos, $email, $rol, $password);
    header("Location: usuarios_crud.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/navigation.css">
    <link rel="stylesheet" href="../assets/css/edit.css">
</head>
<body>

<?php include "../vistas/header.php"; ?>
    <div class="edit-container">
    <div class="edit-card">
<h1>Editar usuario</h1>
<form method="post">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $usuario["nombre"] ?>" required><br>

    <label>Apellidos:</label><br>
    <input type="text" name="apellidos" value="<?= $usuario["apellidos"] ?>" required><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $usuario["email"] ?>" required><br>

    <label>Contraseña (dejar vacío si no quieres cambiarla):</label><br>
    <input type="text" name="password"><br>

    <label>Rol:</label><br>
    <select name="rol" required>
        <option value="usuario" <?= $usuario["rol"]=="usuario"?"selected":"" ?>>Usuario</option>
        <option value="admin" <?= $usuario["rol"]=="admin"?"selected":"" ?>>Admin</option>
    </select><br><br>

    <button type="submit">Actualizar usuario</button>
</form>
<a href="usuarios_crud.php">Volver a lista</a>
    </div>
    </div>