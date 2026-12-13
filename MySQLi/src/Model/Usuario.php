<?php

namespace Model;

use Database\Database;

class Usuario
{
    public function crear(string $nombre, string $telefono): bool
    {
        $conn = Database::getConexion();
        $stmt = $conn->prepare('INSERT INTO usuario (nombre, telefono) VALUES (?, ?)');
        $stmt->bind_param('ss', $nombre, $telefono);

        return $stmt->execute();
    }
    public function obtenerTodos(): array
    {
        $conn = Database::getConexion();
        $stmt = $conn->prepare('SELECT id, nombre, telefono FROM usuario');
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $conn = Database::getConexion();
        $stmt = $conn->prepare('SELECT id, nombre, telefono FROM usuario WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();

        return $usuario !== null ? $usuario : null;
    }
    public function actualizar(int $id, string $nombre, string $telefono): bool
    {
        $conn = Database::getConexion();
        $stmt = $conn->prepare('UPDATE usuario SET nombre = ?, telefono = ? WHERE id = ?');
        $stmt->bind_param('ssi', $nombre, $telefono, $id);

        return $stmt->execute();
    }
    public function eliminar(int $id): bool
    {
        $conn = Database::getConexion();
        $stmt = $conn->prepare('DELETE FROM usuario WHERE id = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }
}
