<?php
require_once 'autoload.php';

$controller = $_GET['controller'] ?? 'Usuario';
$controller = ucfirst($controller) . 'Controller';

$action = $_GET['action'] ?? 'index';
$parametro = $_GET['id'] ?? null;

if (!class_exists($controller)) {
    echo "Error: el controlador '$controller' no existe.";
    exit;
}

$controllerObjeto = new $controller();

if (!method_exists($controllerObjeto, $action)) {
    echo "Error: la acción '$action' no existe en el controlador '$controller'.";
    exit;
}

if ($parametro !== null) {
    $controllerObjeto->$action($parametro);
} else {
    $controllerObjeto->$action();
}
