<?php
include __DIR__ . '/../src/router.php';
include __DIR__ . '/../src/actions.php';

$routes = include __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
