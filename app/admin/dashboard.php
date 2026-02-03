<?php
session_start();
require_once "../clases/Viaje.php";
require_once "../clases/Usuario.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Datos para mostrar en dashboard
$totalViajes = count(Viaje::obtenerTodos());
$totalUsuarios = count(Usuario::obtenerTodos());
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Panel de administración</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/dashboard.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="dashboard-container">
            <h1>Panel de administración</h1>

            <div class="dashboard-section">
                <h2>Resumen</h2>
                <p>Total de viajes: <?= $totalViajes ?></p>
                <p>Total de usuarios: <?= $totalUsuarios ?></p>
            </div>

            <div class="dashboard-section">
                <h2>Accesos rápidos</h2>
                <ul>
                    <li><a href="viajes_crud.php">Administrar Viajes</a></li>
                    <li><a href="usuarios_crud.php">Administrar Usuarios</a></li>
                </ul>
            </div>
        </div>
        <?php include "../vistas/footer.php"; ?>