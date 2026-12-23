<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements_disponible = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\' ORDER BY id')->fetchAll();

$equipement_choisi = isset($_GET['equipement']) ? (int) $_GET['equipement'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $message_alerte = '';

  if (trim($_POST['emprunteur']) == '') {
    $message_alerte .= 'Le nom de l\'emprunteur est obligatoire.<br />';
  }

  if (trim($_POST['email']) == '') {
    $message_alerte .= 'L\'adresse e-mail est requise.<br />';
  } else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $message_alerte .= 'L\'adresse e-mail n\'est pas valide.<br />';
  }

  if (trim($_POST['date_sortie']) == '' || trim($_POST['date_retour']) == '') {
    $message_alerte .= 'Les dates de sortie et de retour sont obligatoires.<br />';
  } else if ($_POST['date_sortie'] > $_POST['date_retour']) {
    $message_alerte .= 'La date de sortie ne peut pas être postérieure à la date de retour.<br />';
  }

  if (!isset($_POST['equipement']) || !in_array((int) $_POST['equipement'], array_column($equipements_disponible, 'id'))) {
    $message_alerte .= 'L\'équipement sélectionné n\'est pas disponible.<br />';
  }

  if (trim($message_alerte) == '') {
    $emprunteur = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement_id = (int) $_POST['equipement'];
    $date_sortie = $_POST['date_sortie'];
    $date_retour = $_POST['date_retour'];
    $remarques = $_POST['remarques'];

    $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour, $remarques]);

    $stmt = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?');
    $stmt->execute([$equipement_id]);

    header('Location: detail.php?id=' . $equipement_id);
    exit;
  }
}

$page_title = 'Nouveau prêt';
$active_formulaire = true;
include __DIR__ . '/inc/header.php';
?>

<div class="container-fluid text-center d-grid gap-0 row-gap-3">
  <h2>Nouveau prêt</h2>
  <?php if (isset($message_alerte) && trim($message_alerte) != ''): ?>
    <div class="alert alert-danger" role="alert">
      <?= $message_alerte ?>
    </div>
  <?php endif; ?>
  <form class="row g-3" action="#" method="post">
    <label for="emprunteur">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" name="emprunteur" required
      <?= isset($_POST['emprunteur']) ? 'value="' . $_POST['emprunteur'] . '"' : '' ?> />

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required <?= isset($_POST['email']) ? 'value="' . $_POST['email'] . '"' : '' ?> />

    <label for="equipement">Équipement</label>
    <select id="equipement" name="equipement">
      <?php foreach ($equipements_disponible as $equipement): ?>
        <?php if ($equipement_choisi === (int) $equipement['id'] || (isset($_POST['equipement']) && $_POST['equipement'] == (int) $equipement['id'])): ?>
          <option value="<?= (int) $equipement['id'] ?>" selected><?= e($equipement['designation']) ?></option>
        <?php else: ?>
          <option value="<?= (int) $equipement['id'] ?>"><?= e($equipement['designation']) ?></option>
        <?php endif; ?>
      <?php endforeach; ?>
    </select>

    <div class="d-flex">
      <div class="col-md-6">
        <label for="date_sortie">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" required <?= isset($_POST['date_sortie']) ? 'value="' . $_POST['date_sortie'] . '"' : '' ?> />
      </div>
      <div class="col-md-6">
        <label for="date_retour">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" required <?= isset($_POST['date_retour']) ? 'value="' . $_POST['date_retour'] . '"' : '' ?> />
      </div>
    </div>

    <label for="remarques">Remarques</label>
    <textarea id="remarques" name="remarques" rows="3"><?= isset($_POST['remarques']) ? e($_POST['remarques']) : '' ?></textarea>

    <button class="btn btn-primary" type="submit">
      Enregistrer le prêt
    </button>
  </form>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>