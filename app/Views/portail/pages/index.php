<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Accueil | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Découvrez les missions, le budget, les publications et les actualités du ministère au Burundi.<?= $this->endSection() ?>

<?php
$slides = $slides ?: [
    ['image' => 'assets/portail/images/bujumbura.webp', 'title' => 'Bujumbura et le lac Tanganyika', 'summary' => 'Tequendamia', 'credit' => 'https://commons.wikimedia.org/wiki/File:Bujumbura.JPG'],
    ['image' => 'assets/portail/images/gitega.webp', 'title' => 'Vue de Gitega', 'summary' => 'Elniyo', 'credit' => 'https://commons.wikimedia.org/wiki/File:View_de_Gitega.jpg'],
    ['image' => 'assets/portail/images/lac-tanganyika.webp', 'title' => 'Bords du lac Tanganyika', 'summary' => 'Macabe5387', 'credit' => 'https://commons.wikimedia.org/wiki/File:Beach_in_Bujumbura.jpg'],
];
$imageUrl = static fn (string $image): string => str_starts_with($image, 'assets/') ? base_url($image) : $image;
$ministerName = $portrait['title'] ?? 'Dr Alain Ndikumana';
?>
<?= $this->section('content') ?>
    
    <section class="hero" <?= count($slides) > 1 ? 'data-carousel' : '' ?> aria-label="Présentation du portail">
      <div class="hero-gallery" aria-hidden="true">
        <?php foreach ($slides as $index => $slide): ?>
          <img class="hero-slide<?= $index === 0 ? ' is-current' : '' ?>"
               src="<?= esc($imageUrl($slide['image']), 'attr') ?>" alt=""
               <?= $index === 0 ? 'fetchpriority="high"' : 'decoding="async"' ?>>
        <?php endforeach ?>
      </div>
      <div class="hero-shade"></div>
      <div class="container hero-layout">
        <div class="hero-content">
          <h1><?= esc($fiche['title'] ?? 'Finances publiques, budget et économie numérique') ?></h1>
          <p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Consultez les documents budgétaires, les textes officiels et l’actualité du ministère.') ?></p>
          <div class="hero-actions"><a class="btn btn-primary" href="<?= esc(site_url('pages/budget.html'), 'attr') ?>">Explorer le budget <span aria-hidden="true">→</span></a><a class="btn btn-outline" href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>">Découvrir le ministère <span aria-hidden="true">→</span></a></div>
        </div>
        <aside class="hero-document">
          <span>EXERCICE 2026–2027</span>
          <h2>Loi de finances</h2><p>Retrouvez le texte promulgué et les documents de cadrage.</p>
          <a href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#loi-2026">Consulter la loi de finances <span aria-hidden="true">→</span></a>
        </aside>
      </div>
<div class="container hero-carousel-bar">
        <div class="hero-captions" aria-live="off">
          <?php foreach ($slides as $index => $slide): ?>
            <?php if (isset($slide['credit'])): ?>
              <a class="hero-caption" href="<?= esc($slide['credit'], 'attr') ?>" <?= $index === 0 ? '' : 'hidden' ?>>
                <?= esc($slide['title']) ?> <span>· <?= esc($slide['summary']) ?></span>
              </a>
            <?php else: ?>
              <span class="hero-caption" <?= $index === 0 ? '' : 'hidden' ?>>
                <?= esc($slide['title']) ?><?php if ($slide['summary'] !== ''): ?> <span>· <?= esc($slide['summary']) ?></span><?php endif ?>
              </span>
            <?php endif ?>
          <?php endforeach ?>
        </div>
        <div class="hero-controls" hidden>
          <button type="button" data-prev aria-label="Photo précédente">‹</button>
          <span data-slide-count>1 / <?= count($slides) ?></span>
          <button type="button" data-next aria-label="Photo suivante">›</button>
          <button type="button" data-play>Mettre en pause</button>
        </div>
      </div>
    </section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <div class="quick-strip"><div class="container quick-grid">
      <a class="quick-card" href="<?= esc(site_url('pages/budget.html'), 'attr') ?>"><span aria-hidden="true">▤</span>Budget de l’État<b aria-hidden="true">→</b></a>
      <a class="quick-card" href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>"><span aria-hidden="true">§</span>Textes réglementaires<b aria-hidden="true">→</b></a>
      <a class="quick-card" href="<?= esc(site_url('pages/publications.html'), 'attr') ?>"><span aria-hidden="true">▣</span>Publications et PTBA<b aria-hidden="true">→</b></a>
      <a class="quick-card" href="<?= esc(site_url('pages/services.html'), 'attr') ?>"><span aria-hidden="true">◎</span>Services aux usagers<b aria-hidden="true">→</b></a>
    </div></div>
    <section class="section container minister-intro" aria-labelledby="missions-accueil">
<aside class="minister-card" id="ministre" aria-labelledby="minister-name">
    <img src="<?= esc($imageUrl($portrait['image'] ?? 'assets/portail/images/ministre.webp'), 'attr') ?>" width="700" height="661" loading="lazy" alt="<?= esc('Portrait de ' . $ministerName, 'attr') ?>">
    <div><p class="doc-kind">Le ministre</p><h2 id="minister-name"><?= esc($ministerName) ?></h2>
    <p><?= esc(($portrait['summary'] ?? '') ?: 'Ministre des Finances, du Budget et de l’Économie Numérique') ?></p>
    <a class="text-link" href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#cabinet">Le cabinet du ministre →</a></div>
    </aside>
      <div class="minister-mission">
        <h2 id="missions-accueil">Le rôle du ministère</h2>
        <p><?= nl2br(esc($portrait['body'] ?? 'Le ministère prépare et suit le budget de l’État, pilote la gestion des finances publiques et accompagne le développement de l’économie numérique.')) ?></p>
        <a class="text-link" href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#missions">Consulter les missions du ministère →</a>
      </div>
    </section>
    <section class="section container">
      <div class="section-heading"><h2>Actualités du ministère</h2><a class="text-link" href="<?= esc(site_url('pages/actualites.html'), 'attr') ?>">Toutes les actualités →</a></div>
      <div class="news-grid"><?php if ($dynamic): ?>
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
        </article><?php endif ?></div>
    </section>
    <?php if ($documents !== []): ?>
      <section class="section container" aria-labelledby="publications-accueil">
        <div class="section-heading">
          <h2 id="publications-accueil">Publications</h2>
          <a class="text-link" href="<?= esc(site_url('pages/publications.html'), 'attr') ?>">Toutes les publications →</a>
        </div>
        <div class="partner-grid">
          <?php foreach ($documents as $document): ?>
            <a class="partner-card" href="<?= esc($document['target'], 'attr') ?>">
              <span><strong><?= esc($document['title']) ?></strong><?php if ($document['summary'] !== ''): ?><small><?= esc($document['summary']) ?></small><?php endif ?></span>
              <span aria-hidden="true">↗</span>
            </a>
          <?php endforeach ?>
        </div>
      </section>
    <?php endif ?>

<section class="section container"><div><div class="section-heading"><h2>En vidéo</h2><a class="text-link" href="<?= esc(site_url('pages/actualites.html'), 'attr') ?>#videos">Actualités en vidéo →</a></div><?php if ($dynamic): ?>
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
    </article><?php endif ?></div></section>
    <section class="mission-band"><div class="container mission-layout">
      <div><h2>Préparer et suivre le budget de l’État</h2><p>La lettre de cadrage présente les enveloppes budgétaires et le calendrier de préparation de l’exercice 2026–2027.</p><a class="btn btn-light" href="https://finances.gov.bi/wp-content/uploads/2026/04/LETTRE-DE-CADRAGE-BUDGETAIRE-MINI-TOUS-1.pdf">Ouvrir la lettre de cadrage (PDF) <span aria-hidden="true">→</span></a></div>
      <div><h2>Trouver une publication</h2><form class="search-form" action="<?= esc(site_url('pages/recherche.html'), 'attr') ?>"><label for="home-query">Document, thème ou exercice</label><div><input id="home-query" name="q" type="search" required placeholder="Ex. budget citoyen"><button type="submit" class="btn btn-primary">Rechercher</button></div></form></div>
    </div></section>
    <section class="section container" id="liens-utiles"><div class="section-heading"><h2>Liens utiles</h2></div><div class="partner-grid"><?php if ($dynamic): ?>
          <?php foreach ($links as $link): ?>
            <a class="partner-card" href="<?= esc($link['target'], 'attr') ?>"><span><strong><?= esc($link['title']) ?></strong><small><?= esc($link['summary']) ?></small></span><span aria-hidden="true">↗</span></a>
          <?php endforeach ?>
          <?php if ($links === []): ?><p>Aucun lien publié.</p><?php endif ?>
          <?php else: ?><a class="partner-card" href="https://www.obr.bi/"><span class="partner-mark">OBR</span><span><strong>Office Burundais des Recettes</strong><small>Fiscalité et douanes</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.brb.bi/"><span class="partner-mark">BRB</span><span><strong>Banque de la République du Burundi</strong><small>Monnaie et secteur bancaire</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.insbu.bi/"><span class="partner-mark">INSBU</span><span><strong>Institut National de la Statistique du Burundi</strong><small>Statistiques nationales</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.arct.gov.bi/"><span class="partner-mark">ARCT</span><span><strong>Agence de Régulation et de Contrôle des Télécommunications</strong><small>Télécommunications</small></span><span aria-hidden="true">↗</span></a><?php endif ?></div></section>

  <?= $this->endSection() ?>

<?= $this->section('afterFooter') ?>
<?= $this->include('portail/video') ?>
<?= $this->endSection() ?>
