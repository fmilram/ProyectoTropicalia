<?php
require_once "../clases/Viaje.php";

$viajes = Viaje::obtenerTodos();

if (isset($_GET['orden'])) {
    switch ($_GET['orden']) {
        case 'pais':
            usort($viajes, fn($a, $b) => strcmp($a['tipo_viaje'], $b['tipo_viaje']));
            break;
        case 'fecha':
            usort($viajes, fn($a, $b) => strtotime($a['fecha_inicio']) - strtotime($b['fecha_inicio']));
            break;
        case 'precio':
            usort($viajes, fn($a, $b) => $a['precio'] - $b['precio']);
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Buscador de Viajes</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/footer.css">
        <link rel="stylesheet" href="../assets/css/buscador.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>

        <div class="filtros">
            <a href="buscador.php?orden=pais">Ordenar por País</a>
            <a href="buscador.php?orden=fecha">Ordenar por Fecha</a>
            <a href="buscador.php?orden=precio">Ordenar por Precio</a>
        </div>

        <div class="grid-viajes">
            <?php foreach ($viajes as $viaje): ?>
                <div class="viaje-card">
                    <img src="../assets/<?= $viaje['imagen'] ?>" alt="<?= $viaje['titulo'] ?>">
                    <div class="contenido">
                        <h3><?= $viaje['titulo'] ?></h3>
                        <p><?= $viaje['descripcion'] ?></p>
                        <p><strong>Precio:</strong> <?= $viaje['precio'] ?> €</p>
                        <a href="detalle_viaje.php?id=<?= $viaje['id_viaje'] ?>">Ver más</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <h1> © Tropicalia S.L. </h1>
        <?php include "../vistas/footer.php"; ?>
    </body>
</html>
