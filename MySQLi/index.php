<?php

use Controller\UsuarioController;
use View\VistaUsuario;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaUsuario();
$controller = new UsuarioController($vista);

// Ejemplos de cómo el index llama cada operación del CRUD:

// CREATE:
// echo $controller->guardarUsuario("Carlos", "3001234567");

// READ:
echo $controller->mostrarUsuarios();

// UPDATE:
// echo $controller->actualizarUsuario(1, "Carlos Ruiz", "3119998877");

// DELETE:
// echo $controller->eliminarUsuario(1);
