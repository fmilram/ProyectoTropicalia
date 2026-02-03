<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../public/login.php");
    exit;
}

require_once "../clases/Viaje.php";

$usuario = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Mi perfil</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
        <link rel="stylesheet" href="../assets/css/perfil.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>
        <div class="profile-container">
            <div class="profile-card">
                <h1>Mi cuenta</h1>

                <p><strong>Nombre:</strong> <?= $usuario["nombre"] ?></p>
                <p><strong>Apellidos:</strong> <?= $usuario["apellidos"] ?></p>
                <p><strong>Email:</strong> <?= $usuario["email"] ?></p>
                <p><strong>Rol:</strong> <?= $usuario["rol"] ?></p>

                <hr>

                <ul>
                    <li><a href="reservas.php">Mis viajes</a></li>
                    <li><a href="../public/index.php">Volver al inicio</a></li>
                    <li><a href="../public/logout.php">Cerrar sesión</a></li>
                </ul>

                <?php if ($usuario["favorito"]): ?>
                    <p><strong>Viaje favorito:</strong> 
                        <?php
                        $viaje_fav = Viaje::obtenerPorId($usuario["viaje_favorito_id"]);
                        echo $viaje_fav["titulo"];
                        ?>
                    </p>
                <?php endif; ?>

                <?php if ($usuario["rol"] === "admin"): ?>
                    <hr>
                    <a href="../admin/dashboard.php">Panel de administración</a>
                <?php endif; ?>
            </div>
        </div>
        <h1> © Tropicalia S.L. </h1>
        <?php include "../vistas/footer.php"; ?>
    </body>
</html>
