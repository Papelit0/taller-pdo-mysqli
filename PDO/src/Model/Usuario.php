<?php

namespace Model;

use Database\Database;
use PDO;

class Usuario
{
    public function crear(string $nombre, string $telefono): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('INSERT INTO usuario (nombre, telefono) VALUES (?, ?)');

        return $stmt->execute([$nombre, $telefono]);
    }
    public function obtenerTodos(): array
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('SELECT id, nombre, telefono FROM usuario');
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function buscarPorId(int $id): ?array
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('SELECT id, nombre, telefono FROM usuario WHERE id = ?');
        $stmt->execute([$id]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario !== false ? $usuario : null;
    }

    public function actualizar(int $id, string $nombre, string $telefono): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('UPDATE usuario SET nombre = ?, telefono = ? WHERE id = ?');

        return $stmt->execute([$nombre, $telefono, $id]);
    }
    public function eliminar(int $id): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('DELETE FROM usuario WHERE id = ?');

        return $stmt->execute([$id]);
    }
}
