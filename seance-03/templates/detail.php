<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipement_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : null;

if ($equipement_id === null) {
  echo "Identifiant d'équipement invalide.";
  http_response_code(404);
  exit;
}

$equipement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$equipement->execute([$equipement_id]);
$equipement = $equipement->fetch();

if ($equipement === false) {
  echo "Identifiant d'équipement inexistant.";
  http_response_code(404);
  exit;
}

$historique_prets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$historique_prets->execute([$equipement_id]);
$historique_prets = $historique_prets->fetchAll();

$page_title = 'Détails de l\'équipement';
include __DIR__ . '/inc/header.php';
?>

<div class="container text-center d-grid gap-0 row-gap-3">
  <div class="text-start">
    <a class="btn btn-link" href="liste.php">
      <h5><-- Retour à la liste</h2>
    </a>
  </div>

  <div class="card">
    <div class="card-body">
      <h5 class="card-title"><?= e($equipement['reference'] . ' ' . $equipement['designation']) ?>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <span class="badge text-bg-success"><?= e($equipement['etat']) ?></span>
        <?php elseif ($equipement['etat'] === 'Prêté'): ?>
          <span class="badge text-bg-warning"><?= e($equipement['etat']) ?></span>
        <?php elseif ($equipement['etat'] === 'En panne'): ?>
          <span class="badge text-bg-danger"><?= e($equipement['etat']) ?></span>
        <?php endif; ?>
      </h5>
      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
      <?php endif; ?>
    </div>
  </div>

  <div>
    <h2>Historique des prêts</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Nom de l'emprunteur</th>
          <th>Date d'emprunt</th>
          <th>Date de retour</th>
        </tr>
      </thead>

      <tbody>
        <?php if (empty($historique_prets)): ?>
          <tr>
            <td colspan="3" class="text-center text-secondary">Aucun prêt enregistré pour cet équipement.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($historique_prets as $pret): ?>
            <tr>
              <td><?= e($pret['emprunteur']) ?></td>
              <td><?= e($pret['date_sortie']) ?></td>
              <td><?= isset($pret['date_retour_effective']) ? e($pret['date_retour_effective']) : 'Non retourné' ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>

    </table>
  </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>