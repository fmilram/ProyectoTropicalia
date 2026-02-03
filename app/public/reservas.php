<?php
session_start();
require_once "../clases/Usuario.php";
require_once "../clases/Viaje.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: ../public/login.php");
    exit;
}

$usuario = $_SESSION["usuario"];
$viajes_favoritos = Usuario::obtenerFavoritos($usuario["id_usuario"]);

if ($_POST) {
    if (isset($_POST["quitar_favorito_id"])) {
        $viaje_id = $_POST["quitar_favorito_id"];
        Usuario::quitarFavorito($usuario["id_usuario"], $viaje_id);
        $viajes_favoritos = Usuario::obtenerFavoritos($usuario["id_usuario"]);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Mis reservas</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/reservas.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>
        <div class="reservas-container">

            <h1>Mis viajes favoritos</h1>

            <?php if ($viajes_favoritos): ?>
                <?php foreach ($viajes_favoritos as $viaje_favorito): ?>
                    <div class="reserva-card">
                        <img src="../../app/assets/<?= $viaje_favorito["imagen"] ?>" alt="<?= $viaje_favorito["titulo"] ?>">

                        <div class="reserva-info">
                            <h2><?= $viaje_favorito["titulo"] ?></h2>
                            <p><?= $viaje_favorito["descripcion"] ?></p>
                            <ul>
                                <li>Fecha inicio: <?= $viaje_favorito["fecha_inicio"] ?></li>
                                <li>Fecha fin: <?= $viaje_favorito["fecha_fin"] ?></li>
                                <li>Precio: <?= $viaje_favorito["precio"] ?> €</li>
                                <li>Plazas disponibles: <?= $viaje_favorito["plazas"] ?></li>
                                <li>Tipo de viaje: <?= $viaje_favorito["tipo_viaje"] ?></li>
                            </ul>

                            <form method="post">
                                <input type="hidden" name="quitar_favorito_id" value="<?= $viaje_favorito["id_viaje"] ?>">
                                <button type="submit">Quitar de favoritos ⭐</button>
                            </form>
                        </div>
                    </div>
                    <hr>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No tienes ningún viaje marcado como favorito.</p>
            <?php endif; ?>

            <a href="perfil.php">Volver a Mi cuenta</a>

        </div>
        <?php include "../vistas/footer.php"; ?>
    </body>
</html>
