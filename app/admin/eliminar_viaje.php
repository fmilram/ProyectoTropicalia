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

Viaje::eliminar($_GET["id"]);
header("Location: viajes_crud.php");
exit;
