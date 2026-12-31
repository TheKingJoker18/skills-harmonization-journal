<?php
include __DIR__ . '/../src/helpers.php';
include __DIR__ . '/../src/router.php';

$routes = include __DIR__ . '/../src/routes.php';

header('Content-Type: text/plain; charset=UTF-8');

echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
echo 'Chemin   : ' . chemin_courant() . "\n";
echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";

repartir($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $routes);
