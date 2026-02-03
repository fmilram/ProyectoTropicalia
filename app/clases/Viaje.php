<?php

require_once "Database.php";

class Viaje {

    public static function obtenerTodos() {

        $db = Database::conectar();
        $stmt = $db->prepare("SELECT * FROM viajes");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerDestacados() {

        $db = Database::conectar();
        $stmt = $db->prepare("SELECT * FROM viajes WHERE destacado = 1");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerPorId($id) {

        $db = Database::conectar();
        $stmt = $db->prepare("SELECT * FROM viajes WHERE id_viaje = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function crear($titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen) {
        $db = Database::conectar();
        $stmt = $db->prepare("INSERT INTO viajes (titulo, descripcion, fecha_inicio, fecha_fin, precio, destacado, tipo_viaje, plazas, imagen) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen]);
    }

    public static function actualizar($id_viaje, $titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen) {
        $db = Database::conectar();
        $stmt = $db->prepare("UPDATE viajes SET titulo=?, descripcion=?, fecha_inicio=?, fecha_fin=?, precio=?, destacado=?, tipo_viaje=?, plazas=?, imagen=? WHERE id_viaje=?");
        $stmt->execute([$titulo, $descripcion, $fecha_inicio, $fecha_fin, $precio, $destacado, $tipo_viaje, $plazas, $imagen, $id_viaje]);
    }

    public static function eliminar($id_viaje) {
        $db = Database::conectar();
        $stmt = $db->prepare("DELETE FROM viajes WHERE id_viaje=?");
        $stmt->execute([$id_viaje]);
    }
}
