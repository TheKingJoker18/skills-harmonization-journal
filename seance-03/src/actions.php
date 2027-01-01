<?php
include 'db.php';

function action_accueil()
{
  $donnees = [];

  $pdo = connecter();
  $donnees['nbr_equipements_etat'] = $pdo->query('SELECT etat, COUNT(*) AS nbr FROM equipements GROUP BY etat')->fetchAll();

  vue('accueil', $donnees, 'Accueil');
}


function action_liste()
{
  $donnees = [];

  $pdo = connecter();
  $donnees['equipements'] = [];

  if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $q = trim($_GET['q']);
    $donnees['equipements'] = $pdo->prepare('SELECT * FROM equipements WHERE designation = ?');
    $donnees['equipements']->execute([$q]);
    $donnees['equipements'] = $donnees['equipements']->fetchAll();
  } else {
    $donnees['equipements'] = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
  }

  $donnees['nav_active_liste'] = true;

  vue('liste', $donnees, 'Équipements');
}

function action_detail(int $equipement_id)
{
  $donnees = [];

  $pdo = connecter();

  $donnees['equipement'] = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
  $donnees['equipement']->execute([$equipement_id]);
  $donnees['equipement'] = $donnees['equipement']->fetch();

  if ($donnees['equipement'] === false) {
    erreur(404, "Identifiant d'équipement inexistant.");
    exit;
  }

  $donnees['historique_prets'] = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
  $donnees['historique_prets']->execute([$equipement_id]);
  $donnees['historique_prets'] = $donnees['historique_prets']->fetchAll();

  vue('detail', $donnees, 'Détails de l\'équipement');
}

function action_formulaire()
{
  $donnees = [];

  $pdo = connecter();

  $donnees['equipements_disponible'] = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\' ORDER BY id')->fetchAll();

  $donnees['equipement_choisi'] = isset($_GET['equipement']) ? (int) $_GET['equipement'] : null;

  $donnees['nav_active_formulaire'] = true;

  vue('formulaire', $donnees, 'Nouveau prêt');
}

function action_enregistrer()
{
  $donnees = [];

  $pdo = connecter();

  $donnees['equipements_disponible'] = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\' ORDER BY id')->fetchAll();

  $donnees['message_alerte'] = '';
  $donnees['form_data'] = $_POST;

  if (trim($donnees['form_data']['emprunteur']) == '') {
    $donnees['message_alerte'] .= 'Le nom de l\'emprunteur est obligatoire.<br />';
  }

  if (trim($donnees['form_data']['email']) == '') {
    $donnees['message_alerte'] .= 'L\'adresse e-mail est requise.<br />';
  } else if (!filter_var($donnees['form_data']['email'], FILTER_VALIDATE_EMAIL)) {
    $donnees['message_alerte'] .= 'L\'adresse e-mail n\'est pas valide.<br />';
  }

  if (trim($donnees['form_data']['date_sortie']) == '' || trim($donnees['form_data']['date_retour']) == '') {
    $donnees['message_alerte'] .= 'Les dates de sortie et de retour sont obligatoires.<br />';
  } else if ($donnees['form_data']['date_sortie'] > $donnees['form_data']['date_retour']) {
    $donnees['message_alerte'] .= 'La date de sortie ne peut pas être postérieure à la date de retour.<br />';
  }

  if (!isset($donnees['form_data']['equipement']) || !in_array((int) $donnees['form_data']['equipement'], array_column($donnees['equipements_disponible'], 'id'))) {
    $donnees['message_alerte'] .= 'L\'équipement sélectionné n\'est pas disponible.<br />';
  }

  if (trim($donnees['message_alerte']) == '') {
    $emprunteur = $donnees['form_data']['emprunteur'];
    $email = $donnees['form_data']['email'];
    $equipement_id = (int) $donnees['form_data']['equipement'];
    $date_sortie = $donnees['form_data']['date_sortie'];
    $date_retour = $donnees['form_data']['date_retour'];
    $remarques = $donnees['form_data']['remarques'];

    $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour, $remarques]);

    $stmt = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?');
    $stmt->execute([$equipement_id]);

    rediriger('/equipements/' . $equipement_id);
  }

  $donnees['nav_active_formulaire'] = true;

  vue('formulaire', $donnees, 'Nouveau prêt');
}

function action_retour(int $equipement_id)
{
  $pdo = connecter();

  $equipement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
  $equipement->execute([$equipement_id]);
  $equipement = $equipement->fetch();

  if ($equipement === false) {
    erreur(404, "Identifiant d'équipement inexistant.");
    exit;
  } elseif ($equipement['etat'] !== 'Prêté') {
    erreur(400, "L'équipement n'est pas actuellement prêté.");
    exit;
  } else {
    $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE equipement_id = ? AND date_retour_effective IS NULL");
    $stmt->execute([$equipement_id]);

    $stmt = $pdo->prepare('UPDATE equipements SET etat = \'Disponible\' WHERE id = ?');
    $stmt->execute([$equipement_id]);
  }

  rediriger('/equipements/' . $equipement_id);
}
