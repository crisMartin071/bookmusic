<?php
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$allowed_routes = [
    '/' => 'home.php', 
    '/contacto' => 'contact.php',
    '/tarifas' => 'tarifas.php',
    '/generador' => 'generador.php',
    '/crearTarifa' => 'crearTarifa.php'
]; 
 
if (array_key_exists($request, $allowed_routes)) { 
    require __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 
$allowed_routes[$request]; 
} else { 
    http_response_code(404); 
    require __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 
'404.php'; 
}