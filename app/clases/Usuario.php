<?php

require_once "Database.php";

class Usuario {

    public static function registrar($nombre, $apellidos, $email, $password) {

        $db = Database::conectar();
        $stmt = $db->prepare(
                "INSERT INTO usuarios (nombre, apellidos, email, password) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $nombre,
            $apellidos,
            $email,
            $password
        ]);
    }

    public static function login($email, $password) {

        $db = Database::conectar();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && $password === $usuario["password"]) {
            return $usuario;
        }

        return false;
    }

    public static function marcarFavorito($id_usuario, $id_viaje) {
        $db = Database::conectar();
        $stmt = $db->prepare("INSERT IGNORE INTO favoritos (id_usuario, id_viaje) VALUES (?, ?)");
        $stmt->execute([$id_usuario, $id_viaje]);
    }

    public static function quitarFavorito($id_usuario, $id_viaje) {
        $db = Database::conectar();
        $stmt = $db->prepare("DELETE FROM favoritos WHERE id_usuario=? AND id_viaje=?");
        $stmt->execute([$id_usuario, $id_viaje]);
    }

    public static function obtenerFavoritos($id_usuario) {
        $db = Database::conectar();
        $stmt = $db->prepare("
        SELECT v.* 
        FROM viajes v
        INNER JOIN favoritos f ON v.id_viaje = f.id_viaje
        WHERE f.id_usuario = ?
    ");
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function esFavorito($id_usuario, $id_viaje) {
        $db = Database::conectar();
        $stmt = $db->prepare("SELECT 1 FROM favoritos WHERE id_usuario=? AND id_viaje=?");
        $stmt->execute([$id_usuario, $id_viaje]);
        return $stmt->fetchColumn() ? true : false;
    }

    public static function obtenerTodos() {
        $db = Database::conectar();
        $stmt = $db->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerPorId($id_usuario) {
        $db = Database::conectar();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id_usuario=?");
        $stmt->execute([$id_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function crear($nombre, $apellidos, $email, $password, $rol) {
        $db = Database::conectar();
        $stmt = $db->prepare("INSERT INTO usuarios (nombre, apellidos, email, password, rol) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellidos, $email, $password, $rol]);
    }

    public static function actualizar($id_usuario, $nombre, $apellidos, $email, $rol, $password = null) {
        $db = Database::conectar();
        if ($password) {
            $stmt = $db->prepare("UPDATE usuarios SET nombre=?, apellidos=?, email=?, rol=?, password=? WHERE id_usuario=?");
            $stmt->execute([$nombre, $apellidos, $email, $rol, $password, $id_usuario]);
        } else {
            $stmt = $db->prepare("UPDATE usuarios SET nombre=?, apellidos=?, email=?, rol=? WHERE id_usuario=?");
            $stmt->execute([$nombre, $apellidos, $email, $rol, $id_usuario]);
        }
    }

    public static function eliminar($id_usuario) {
        $db = Database::conectar();
        $stmt = $db->prepare("DELETE FROM usuarios WHERE id_usuario=?");
        $stmt->execute([$id_usuario]);
    }
}
