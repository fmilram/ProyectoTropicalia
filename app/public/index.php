<?php
require_once "../clases/Viaje.php";

$viajes = Viaje::obtenerDestacados();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Tropicalia Viajes</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
        <link rel="stylesheet" href="../assets/css/buscador.css">
        <link rel="stylesheet" href="../assets/css/index.css">
    </head>
    <body>
        <?php include "../vistas/header.php"; ?>

        <section class="intro">
            <div class="intro-imagen">
                <img src="../assets/img/nuevo_mundo.jpg" alt="Viajes Tropicalia">
            </div>

            <div class="intro-texto">
                <h2>¡DESCUBRE EL NUEVO MUNDO!</h2>
                <p>
                    En Tropicalia Viajes diseñamos experiencias únicas para que descubras
                    los destinos más fascinantes.
                </p>

                <h3>Durante tus viajes podrás:</h3>
                <ul>
                    <li>Visitar monumentos históricos y culturales.</li>
                    <li>Participar en actividades locales y talleres.</li>
                    <li>Disfrutar de excursiones y paisajes únicos.</li>
                    <li>Probar la gastronomía típica de cada destino.</li>
                </ul>
            </div>
        </section>


        <div class="grid-viajes">
            <?php foreach ($viajes as $viaje): ?>
                <div class="viaje-card">
                    <a href="detalle_viaje.php?id=<?= $viaje["id_viaje"] ?>">
                        <img src="../assets/<?= $viaje["imagen"] ?>" alt="<?= $viaje["titulo"] ?>">
                    </a>

                    <div class="contenido">
                        <h3><?= $viaje["titulo"] ?></h3>
                        <p><?= $viaje["descripcion"] ?></p>
                        <p><strong><?= $viaje["precio"] ?> €</strong></p>
                        <a href="detalle_viaje.php?id=<?= $viaje["id_viaje"] ?>">Ver más</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <h1> © Tropicalia S.L. </h1>
        <?php include "../vistas/footer.php"; ?>
    </body>
</html>
