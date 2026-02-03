<?php
session_start();
require_once "../clases/Viaje.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$viajes = Viaje::obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Administrar Viajes</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/crud.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="crud-container">
            <h1>Administrar Viajes</h1>
            <a href="crear_viaje.php">Crear nuevo viaje</a>

            <table class="crud-table">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Precio</th>
                    <th>Destacado</th>
                    <th>Plazas</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
                <?php foreach ($viajes as $viaje): ?>
                    <tr>
                        <td><?= $viaje["id_viaje"] ?></td>
                        <td><?= $viaje["titulo"] ?></td>
                        <td><?= $viaje["tipo_viaje"] ?></td>
                        <td><?= $viaje["precio"] ?> €</td>
                        <td><?= $viaje["destacado"] ? "Sí" : "No" ?></td>
                        <td><?= $viaje["plazas"] ?></td>
                        <td><img src="../../app/assets/<?= $viaje["imagen"] ?>" width="80"></td>
                        <td>
                            <a href="editar_viaje.php?id=<?= $viaje["id_viaje"] ?>" class="btn-editar">Editar</a> | 
                            <a href="eliminar_viaje.php?id=<?= $viaje["id_viaje"] ?>" onclick="return confirm('¿Seguro que quieres eliminar este viaje?')" class="btn-eliminar">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <h1> © Tropicalia S.L. </h1>
        <?php include "../vistas/footer.php"; ?>