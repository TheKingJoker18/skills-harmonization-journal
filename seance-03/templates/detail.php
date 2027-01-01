<?php
$equipement ??= [];
?>

<div class="container text-center d-grid gap-0 row-gap-3">
  <div class="text-start">
    <a class="btn btn-link" href="<?= url('/equipements') ?>">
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
        <a class="btn btn-primary" href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>">Emprunter</a>
      <?php elseif ($equipement['etat'] === 'Prêté'): ?>
        <form method="post" action="<?= url('/prets/' . (int) $equipement['id'] . '/retour') ?>">
          <button class="btn btn-success" type="submit">Retourner</button>
        </form>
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