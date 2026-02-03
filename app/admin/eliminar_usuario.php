<?php
session_start();
require_once "../clases/Usuario.php";

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: usuarios_crud.php");
    exit;
}

Usuario::eliminar($_GET["id"]);
header("Location: usuarios_crud.php");
exit;
