<?php
session_start();
require_once "../clases/Viaje.php";
require_once "../clases/Usuario.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$viaje = Viaje::obtenerPorId($_GET["id"]);
if (!$viaje) {
    header("Location: index.php");
    exit;
}

if ($_POST && isset($_SESSION["usuario"])) {
    $usuario_id = $_SESSION["usuario"]["id_usuario"];
    if (isset($_POST["marcar_favorito"])) {
        Usuario::marcarFavorito($usuario_id, $viaje["id_viaje"]);
    } elseif (isset($_POST["quitar_favorito"])) {
        Usuario::quitarFavorito($usuario_id, $viaje["id_viaje"]);
    }
}

$esFavorito = isset($_SESSION["usuario"]) ? Usuario::esFavorito($_SESSION["usuario"]["id_usuario"], $viaje["id_viaje"]) : false;
?>


<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title><?= $viaje["titulo"] ?></title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/detalle_viaje.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>
        <div class="detalle-container">
            <h1><?= $viaje["titulo"] ?></h1>

            <div class="detalle-content">
                <img src="../assets/<?= $viaje["imagen"] ?>" alt="<?= $viaje["titulo"] ?>">

                <div class="detalle-info">
                    <p>
                     Descubre un nuevo destino con las mejores prestaciones.
                    </p>
                    <p>
                     Disfruta de una experiencia única e inolvidable.
                    </p>

                    <ul>
                        <li>Fecha inicio: <?= $viaje["fecha_inicio"] ?></li>
                        <li>Fecha fin: <?= $viaje["fecha_fin"] ?></li>
                        <li>Precio: <?= $viaje["precio"] ?> €</li>
                        <li>Plazas disponibles: <?= $viaje["plazas"] ?></li>
                        <li>País: <?= $viaje["tipo_viaje"] ?></li>
                    </ul>

                    <form method="post">
                        <?php if (isset($_SESSION["usuario"])): ?>
                            <?php if ($esFavorito): ?>
                                <button type="submit" name="quitar_favorito">Quitar de favoritos ⭐</button>
                            <?php else: ?>
                                <button type="submit" name="marcar_favorito">Marcar como favorito ☆</button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <a href="index.php">Volver</a>
        </div>


    </body>
</html>
