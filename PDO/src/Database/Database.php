<?php

namespace Database;

use PDO;

class Database
{
    private static ?PDO $conexion = null;

    public static function getConexion(): PDO
    {
        // Solo abre la conexión si aún no existe
        if (self::$conexion === null) {
            self::$conexion = new PDO(
                'mysql:host=localhost:3306;dbname=tienda',
                'root',
                '1234'
            );
        }

        return self::$conexion;
    }
}
