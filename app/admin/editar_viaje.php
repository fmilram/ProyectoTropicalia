<?php
session_start();
require_once "../clases/Viaje.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: viajes_crud.php");
    exit;
}

$viaje = Viaje::obtenerPorId($_GET["id"]);
if (!$viaje) {
    header("Location: viajes_crud.php");
    exit;
}

if ($_POST) {
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $precio = $_POST["precio"];
    $destacado = isset($_POST["destacado"]) ? 1 : 0;
    $tipo_viaje = $_POST["tipo_viaje"];
    $plazas = $_POST["plazas"];
    $imagen = $viaje["imagen"];

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $imagen = time() . "_" . $_FILES["imagen"]["name"];
        move_uploaded_file($_FILES["imagen"]["tmp_name"], "../../assets/img/" . $imagen);
    }

    Viaje::actualizar($viaje["id_viaje"], $titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen);
    header("Location: viajes_crud.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar Viaje</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/edit.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="edit-container">
            <div class="edit-card">
                <h1>Editar viaje</h1>
                <form method="post" enctype="multipart/form-data">
                    <label>Título:</label><br>
                    <input type="text" name="titulo" value="<?= $viaje["titulo"] ?>" required><br>

                    <label>Descripción:</label><br>
                    <textarea name="descripcion" required><?= $viaje["descripcion"] ?></textarea><br>

                    <label>Fecha inicio:</label><br>
                    <input type="date" name="fecha_inicio" value="<?= $viaje["fecha_inicio"] ?>" required><br>

                    <label>Fecha fin:</label><br>
                    <input type="date" name="fecha_fin" value="<?= $viaje["fecha_fin"] ?>" required><br>

                    <label>Precio:</label><br>
                    <input type="number" name="precio" step="0.01" value="<?= $viaje["precio"] ?>" required><br>

                    <label>Destacado:</label>
                    <input type="checkbox" name="destacado" <?= $viaje["destacado"] ? "checked" : "" ?>><br>

                    <label>Tipo de viaje:</label><br>
                    <select name="tipo_viaje" required>
                        <option value="Perú" <?= $viaje["tipo_viaje"] == "Perú" ? "selected" : "" ?>>Perú</option>
                        <option value="México" <?= $viaje["tipo_viaje"] == "México" ? "selected" : "" ?>>México</option>
                        <option value="Brasil" <?= $viaje["tipo_viaje"] == "Brasil" ? "selected" : "" ?>>Brasil</option>
                        <option value="Colombia" <?= $viaje["tipo_viaje"] == "Colombia" ? "selected" : "" ?>>Colombia</option>
                        <option value="Chile" <?= $viaje["tipo_viaje"] == "Chile" ? "selected" : "" ?>>Chile</option>
                        <option value="Argentina" <?= $viaje["tipo_viaje"] == "Argentina" ? "selected" : "" ?>>Argentina</option>
                    </select><br>

                    <label>Plazas:</label><br>
                    <input type="number" name="plazas" value="<?= $viaje["plazas"] ?>" required><br>

                    <label>Imagen actual:</label><br>
                    <img src="../../app/assets/<?= $viaje["imagen"] ?>" width="100"><br>
                    <label>Subir nueva imagen:</label><br>
                    <input type="file" name="imagen" accept="image/*"><br><br>

                    <button type="submit">Actualizar viaje</button>
                </form>
                <a href="viajes_crud.php">Volver a lista</a>
            </div>
        </div>