<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Actualités | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Actualités sur le budget, les finances publiques et l’économie numérique.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Actualités</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Actualités') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Actualités sur le budget, les finances publiques et l’économie numérique.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container"><div class="section-heading"><h2>Dossiers et informations</h2></div><div data-filter-area><div class="filter-bar" hidden data-controls>
      <label>Rechercher dans la liste<input type="search" data-query></label>
      <label>Catégorie<select data-kind-filter><option value="">Toutes les catégories</option><option>Budget</option><option>Finances publiques</option><option>Économie numérique</option><option>Communiqué</option></select></label>
      
      </div><p class="filter-count" role="status" data-count></p><div class="news-grid"><?php if ($dynamic): ?>
      <?= $this->include('portail/actualites_dynamiques') ?>
      <?php if ($articles === []): ?><p>Aucune actualité publiée.</p><?php endif ?>
      <?php else: ?><article class="news-card" data-record data-kind="Budget">
          <div class="news-image"><img src="<?= esc(base_url('assets/portail/images/reunion.jpg'), 'attr') ?>" width="840" height="480" loading="lazy" alt=""><span class="category">Budget</span></div>
          <div class="news-body"><time datetime="2026-07-12">12 juillet 2026</time><h3><a href="<?= esc(site_url('pages/actualite-detail.html'), 'attr') ?>">Loi de finances 2026–2027 : préparation des textes d’application</a></h3><p>Une équipe multisectorielle a travaillé du 6 au 11 juillet à la préparation des textes d’application de la loi de finances.</p>
          <a class="read-link" href="<?= esc(site_url('pages/actualite-detail.html'), 'attr') ?>" aria-label="Lire le résumé — Loi de finances 2026–2027 : préparation des textes d’application">Lire le résumé <span aria-hidden="true">→</span></a></div>
        </article>
<article class="news-card" data-record data-kind="Finances publiques">
          <div class="news-image"><img src="<?= esc(base_url('assets/portail/images/budget.jpg'), 'attr') ?>" width="840" height="480" loading="lazy" alt=""><span class="category">Finances publiques</span></div>
          <div class="news-body"><time datetime="2026-06-26">26 juin 2026</time><h3><a href="<?= esc(site_url('pages/cloture-budgetaire.html'), 'attr') ?>">Clôture de l’exercice 2025–2026 et préparation du budget suivant</a></h3><p>Le ministère a examiné l’exécution budgétaire et les dossiers susceptibles d’être reportés à l’exercice suivant.</p>
          <a class="read-link" href="<?= esc(site_url('pages/cloture-budgetaire.html'), 'attr') ?>" aria-label="Lire le résumé — Clôture de l’exercice 2025–2026 et préparation du budget suivant">Lire le résumé <span aria-hidden="true">→</span></a></div>
        </article>
<article class="news-card" data-record data-kind="Économie numérique">
          <div class="news-image"><img src="<?= esc(base_url('assets/portail/images/numerique.jpg'), 'attr') ?>" width="840" height="480" loading="lazy" alt=""><span class="category">Économie numérique</span></div>
          <div class="news-body"><time datetime="2026-06-26">26 juin 2026</time><h3><a href="<?= esc(site_url('pages/marche-numerique.html'), 'attr') ?>">Le Burundi participe aux travaux sur un marché numérique est-africain</a></h3><p>Le Burundi a pris part au forum régional sur le numérique pour le développement, organisé à Arusha, en Tanzanie.</p>
          <a class="read-link" href="<?= esc(site_url('pages/marche-numerique.html'), 'attr') ?>" aria-label="Lire le résumé — Le Burundi participe aux travaux sur un marché numérique est-africain">Lire le résumé <span aria-hidden="true">→</span></a></div>
        </article><?php endif ?></div></div></section><section class="container content-tail" id="videos"><div class="section-heading"><h2>Actualités en vidéo</h2></div><?php if ($dynamic): ?>
      <?= $this->include('portail/videos_dynamiques') ?>
      <?php if ($videos === []): ?><p>Aucune vidéo publiée.</p><?php endif ?>
      <?php else: ?><article class="video-card">
      <a class="video-cover" href="https://www.youtube.com/watch?v=dvl1PySGm_U" data-video="dvl1PySGm_U" aria-label="Lire la vidéo : Le cadrage budgétaire 2026–2027 expliqué par le ministre">
        <img src="<?= esc(base_url('assets/portail/images/video-cadrage.webp'), 'attr') ?>" width="480" height="270" loading="lazy" alt="">
        <span class="video-play" aria-hidden="true">▶</span>
      </a>
      <div class="video-copy"><p class="doc-kind">Iga News · YouTube</p><h3>Le cadrage budgétaire 2026–2027 expliqué par le ministre</h3>
      <p>Le Dr Alain Ndikumana revient sur les orientations de la lettre de cadrage de l’exercice 2026–2027.</p>
      <a class="btn btn-primary" href="https://www.youtube.com/watch?v=dvl1PySGm_U" data-video="dvl1PySGm_U">Regarder la vidéo</a></div>
    </article><?php endif ?></section>
  <?= $this->endSection() ?>

<?= $this->section('afterFooter') ?>
<?= $this->include('portail/video') ?>
<?= $this->endSection() ?>
