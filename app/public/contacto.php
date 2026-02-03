<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Tropicalia Viajes</title>
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/navigation.css">
    <link rel="stylesheet" href="../assets/css/content.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <?php include "../vistas/header.php"; ?>

    <div class="content-container">
        <h1>Información de Contacto</h1>

        <p>Si tienes alguna consulta, comentario o necesitas asistencia, puedes contactarnos a través de los siguientes medios:</p>

        <h2>Dirección</h2>
        <p>Tropicalia Viajes S.L.<br>
        Calle de la Aventura, 123<br>
        28000 Madrid, España</p>

        <h2>Teléfono</h2>
        <p>+34 912 345 678</p>

        <h2>Email</h2>
        <p><a href="mailto:info@tropicaliaviajes.com">info@tropicaliaviajes.com</a></p>

        <h2>Horario de atención</h2>
        <p>Lunes a Viernes: 9:00 - 18:00<br>
        Sábados: 10:00 - 14:00<br>
        Domingos: Cerrado</p>

        <h2>Formulario de contacto</h2>
        <form method="post" class="contact-form">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <textarea name="mensaje" placeholder="Tu mensaje" required></textarea>
            <button type="submit">Enviar mensaje</button>
        </form>
    </div>

    <h1> © Tropicalia S.L. </h1>
    <?php include "../vistas/footer.php"; ?>
</body>
</html>
