<?php
function erreur(int $code, string $message)
{
  http_response_code($code);
  echo "Code : $code | Message : $message";
}

function action_accueil()
{
  echo 'action_accueil';
}


function action_liste()
{
  echo 'action_liste';
}

function action_detail(int $id)
{
  echo 'action_detail : id = ' . $id;
}

function action_formulaire()
{
  echo 'action_formulaire';
}

function action_enregistrer()
{
  echo 'action_enregistrer';
}

function action_retour(int $id)
{
  echo 'action_retour : id = ' . $id;
}
