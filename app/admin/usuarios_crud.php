<?php
session_start();
require_once "../clases/Usuario.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$usuarios = Usuario::obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Administrar Usuarios</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/crud.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="crud-container">
            <h1>Administrar Usuarios</h1>
            <a href="crear_usuario.php">Crear nuevo usuario</a>

            <table class="crud-table">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= $usuario["id_usuario"] ?></td>
                        <td><?= $usuario["nombre"] ?></td>
                        <td><?= $usuario["apellidos"] ?></td>
                        <td><?= $usuario["email"] ?></td>
                        <td><?= $usuario["rol"] ?></td>
                        <td>
                            <a href="editar_usuario.php?id=<?= $usuario["id_usuario"] ?>" class="btn-editar">Editar</a> | 
                            <a href="eliminar_usuario.php?id=<?= $usuario["id_usuario"] ?>" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')" class="btn-eliminar">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php include "../vistas/footer.php"; ?>