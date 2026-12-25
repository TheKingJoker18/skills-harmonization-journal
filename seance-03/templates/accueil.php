<?php
include __DIR__ . '/inc/db.php';

$pdo = connecter();

$nbr_equipements_etat = $pdo->query('SELECT etat, COUNT(*) AS nbr FROM equipements GROUP BY etat')->fetchAll();

$page_title = 'Accueil';
include __DIR__ . '/inc/header.php';
?>

<div class="container text-center d-grid gap-0 row-gap-3">
  <h2>Accueil</h2>
  <p>Nombre d'équipements par état :</p>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($nbr_equipements_etat as $etat): ?>
      <div class="col">
        <?php if ($etat['etat'] === 'Disponible'): ?>
          <div class="card text-bg-success h-100">
          <?php elseif ($etat['etat'] === 'Prêté'): ?>
            <div class="card text-bg-warning h-100">
            <?php elseif ($etat['etat'] === 'En panne'): ?>
              <div class="card text-bg-danger h-100">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= e($etat['etat']) ?></h5>
                <p class="card-text"><?= e($etat['nbr']) ?></p>
              </div>
              </div>
            </div>
          <?php endforeach; ?>
          </div>

          <?php include __DIR__ . '/inc/footer.php'; ?>