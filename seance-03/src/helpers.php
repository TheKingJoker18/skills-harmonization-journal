<?php
// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
  return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function class_etat() {}

function url(string $action)
{
  return e($action);
}

function vue(string $gabarit, array $donnees, string $titre)
{
  extract($donnees);
  $page_title = $titre;
  ob_start();
  include RACINE . '/templates/' . $gabarit . '.php';
  $contenu = ob_get_clean();
  include RACINE . '/templates/layout.php';
}

function rediriger(string $url)
{
  header('Location: ' . $url);
  exit;
}

function erreur(int $code, string $message)
{
  http_response_code($code);
  $page_title = 'Erreur ' . $code;
  ob_start();
  include RACINE . '/templates/erreur.php';
  $contenu = ob_get_clean();
  include RACINE . '/templates/layout.php';
}

function chemin_courant(): string
{
  $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
  return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
