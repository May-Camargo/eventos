<?php
require_once "DB/database.php";
require_once "Controller/UsuarioController.php";

$usuarioController = new UsuarioController($pdo);

$usuarios = $usuarioController->listar();