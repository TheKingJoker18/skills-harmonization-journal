<?php
$chemin = chemin_courant();

$equipements_actif =
  $chemin === '/equipements' ||
  str_starts_with($chemin, '/equipements/');

$formulaire_actif = $chemin === '/prets/nouveau';
?>

<!doctype html>
<html lang="fr" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $page_title . ' | ' . NOM_APPLICATION  ?? NOM_APPLICATION ?></title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link href="/css/style.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
  <div class="sticky-top">
    <nav class="navbar navbar-expand-sm bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNavAltMarkup"
          aria-controls="navbarNavAltMarkup"
          aria-expanded="false"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link <?= $equipements_actif ? 'active' : '' ?>"
              href="<?= url('/equipements') ?>">Équipements</a>
            <a class="nav-link <?= $formulaire_actif ? 'active' : '' ?>"
              href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
          </div>
        </div>

        <div class="form-check form-switch float-end">
          <input
            class="form-check-input"
            type="checkbox"
            value="0"
            id="themeSwitch"
            switch />
          <label class="form-check-label" for="themeSwitch">
            Thème <span id="themeText">Clair</span>
          </label>
        </div>
      </div>
    </nav>
  </div>

  <?= $contenu ?? '' ?>

  <div class="fixed-bottom text-center text-secondary">
    <footer>
      <p>© 2026 ITUniversity</p>
    </footer>
  </div>
</body>

</html>

<script>
  const themeSwitch = document.getElementById("themeSwitch");
  const themeText = document.getElementById("themeText");
  const savedTheme = localStorage.getItem("theme") || "light";

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-bs-theme", theme);
    themeSwitch.checked = theme === "dark";
    themeText.textContent = theme === "dark" ? "Sombre" : "Clair";
  }

  applyTheme(savedTheme);

  themeSwitch.addEventListener("change", function() {
    const theme = this.checked ? "dark" : "light";
    localStorage.setItem("theme", theme);
    applyTheme(theme);
  });
</script>