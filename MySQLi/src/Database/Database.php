<?php
// Se uso un if en conexion para crear un bucle inicial y que guarde esa conexion sin necesidad de estar creando multiples conexiones
// Asi permite tener una sola conexion null porque antes de iniciar no existe pero luego ya esta y simplemente trae la variable con la conexion
namespace Database;

use mysqli;

class Database
{
    private static ?mysqli $conexion = null;

    public static function getConexion(): mysqli
    {
        if (self::$conexion === null) {
            self::$conexion = new mysqli('localhost', 'root', '1234', 'tienda', 3306);
        }

        return self::$conexion;
    }
}
