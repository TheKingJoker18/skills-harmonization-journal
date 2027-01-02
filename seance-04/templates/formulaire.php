<div class="container-fluid text-center d-grid gap-0 row-gap-3">
  <h2>Nouveau prêt</h2>
  <?php if (isset($message_alerte) && trim($message_alerte) != ''): ?>
    <div class="alert alert-danger" role="alert">
      <?= $message_alerte ?>
    </div>
  <?php endif; ?>
  <form class="row g-3" action="<?= url('/prets/nouveau') ?>" method="post">
    <label for="emprunteur">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" name="emprunteur" required
      <?= isset($form_data['emprunteur']) ? 'value="' . $form_data['emprunteur'] . '"' : '' ?> />

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required <?= isset($form_data['email']) ? 'value="' . $form_data['email'] . '"' : '' ?> />

    <label for="equipement">Équipement</label>
    <select id="equipement" name="equipement">
      <?php foreach ($equipements_disponible ?? [] as $equipement): ?>
        <?php if ((isset($equipement_choisi) && $equipement_choisi === (int) $equipement['id']) || (isset($form_data['equipement']) && $form_data['equipement'] == (int) $equipement['id'])): ?>
          <option value="<?= (int) $equipement['id'] ?>" selected><?= e($equipement['designation']) ?></option>
        <?php else: ?>
          <option value="<?= (int) $equipement['id'] ?>"><?= e($equipement['designation']) ?></option>
        <?php endif; ?>
      <?php endforeach; ?>
    </select>

    <div class="d-flex">
      <div class="col-md-6">
        <label for="date_sortie">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" required <?= isset($form_data['date_sortie']) ? 'value="' . $form_data['date_sortie'] . '"' : '' ?> />
      </div>
      <div class="col-md-6">
        <label for="date_retour">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" required <?= isset($form_data['date_retour']) ? 'value="' . $form_data['date_retour'] . '"' : '' ?> />
      </div>
    </div>

    <label for="remarques">Remarques</label>
    <textarea id="remarques" name="remarques" rows="3"><?= isset($form_data['remarques']) ? e($form_data['remarques']) : '' ?></textarea>

    <button class="btn btn-primary" type="submit">
      Enregistrer le prêt
    </button>
  </form>
</div>