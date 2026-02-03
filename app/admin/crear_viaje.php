<?php
session_start();
require_once "../clases/Viaje.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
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

    // Subida de imagen
    $imagen = null;
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $imagen = time() . "_" . $_FILES["imagen"]["name"];
        move_uploaded_file($_FILES["imagen"]["tmp_name"], "../../assets/img/" . $imagen);
    }

    Viaje::crear($titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen);
    header("Location: viajes_crud.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Crear nuevo Viaje</title>
        <link rel="stylesheet" href="../assets/css/header.css">
        <link rel="stylesheet" href="../assets/css/navigation.css">
        <link rel="stylesheet" href="../assets/css/form.css">
    </head>
    <body>

        <?php include "../vistas/header.php"; ?>
        <div class="form-container">
            <div class="form-card">
                <h1>Crear nuevo viaje</h1>
                <form method="post" enctype="multipart/form-data">
                    <label>Título:</label><br>
                    <input type="text" name="titulo" required><br>

                    <label>Descripción:</label><br>
                    <textarea name="descripcion" required></textarea><br>

                    <label>Fecha inicio:</label><br>
                    <input type="date" name="fecha_inicio" required><br>

                    <label>Fecha fin:</label><br>
                    <input type="date" name="fecha_fin" required><br>

                    <label>Precio:</label><br>
                    <input type="number" name="precio" step="0.01" required><br>

                    <label>Destacado:</label>
                    <input type="checkbox" name="destacado"><br>

                    <label>Tipo de viaje:</label><br>
                    <select name="tipo_viaje" required>
                        <option value="Perú">Perú</option>
                        <option value="México">México</option>
                        <option value="Brasil">Brasil</option>
                        <option value="Colombia">Colombia</option>
                        <option value="Chile">Chile</option>
                        <option value="Argentina">Argentina</option>
                    </select><br>

                    <label>Plazas:</label><br>
                    <input type="number" name="plazas" required><br>

                    <label>Imagen:</label><br>
                    <input type="file" name="imagen" accept="image/*"><br><br>

                    <button type="submit">Crear viaje</button>
                </form>
                <a href="viajes_crud.php">Volver a lista</a>
            </div>
        </div>
        