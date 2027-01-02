<?php
include __DIR__ . '/../src/router.php';
include __DIR__ . '/../src/actions.php';

$routes = include __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);

$logFile = __DIR__ . '/../data/access.log';
$stream = fopen($logFile, 'a');

if ($stream === false) {
  throw new RuntimeException('Could not open the log file.');
}

fwrite($stream, date('[Y-m-d H:i:s] ') . $_SERVER['REQUEST_METHOD'] . ' -- ' . chemin_courant() . ' -- ' . http_response_code() . PHP_EOL);
fclose($stream);
