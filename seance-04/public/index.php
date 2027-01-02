<?php
require __DIR__ . '/../config/config.php';

require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());

// Ecriture dans le fichier de log
$logFile = RACINE . '/data/access.log';
$stream = fopen($logFile, 'a');

if ($stream === false) {
  throw new RuntimeException('Could not open the log file.');
}

fwrite($stream, date('[Y-m-d H:i:s] ') . $_SERVER['REQUEST_METHOD'] . ' -- ' . chemin_courant() . ' -- ' . http_response_code() . PHP_EOL);
fclose($stream);
