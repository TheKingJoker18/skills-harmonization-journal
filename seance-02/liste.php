<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = [];

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
  $q = trim($_GET['q']);
  $equipements = $pdo->prepare('SELECT * FROM equipements WHERE designation = ?');
  $equipements->execute([$q]);
  $equipements = $equipements->fetchAll();
} else {
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

$page_title = 'Équipements';
$active_liste = true;
include __DIR__ . '/inc/header.php';
?>

<div class="container text-center d-grid gap-0 row-gap-3">
  <h2>Équipements</h2>
  <form class="d-flex justify-content-center mb-3" method="get" action="#">
    <input class="form-control me-2" type="search" name="q" placeholder="Rechercher..." aria-label="Rechercher" value="<?= isset($q) ? e($q) : '' ?>">
    <button class="btn btn-primary" type="submit">Rechercher</button>
  </form>
  <table class="table table-striped table-hover table-responsive">
    <thead>
      <tr>
        <th>Référence</th>
        <th>Désignation</th>
        <th>État</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($equipements)): ?>
        <tr>
          <td colspan="4" class="text-center text-secondary">Aucun équipement trouvé.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>

            <?php if ($eq['etat'] === 'Disponible'): ?>
              <td><button class="btn btn-success" disabled></button></td>
            <?php elseif ($eq['etat'] === 'Prêté'): ?>
              <td><button class="btn btn-warning" disabled></button></td>
            <?php elseif ($eq['etat'] === 'En panne') : ?>
              <td><button class="btn btn-danger" disabled></button></td>
            <?php endif; ?>

            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>