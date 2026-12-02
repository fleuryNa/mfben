<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Budget de l’État | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Lois de finances, cadrage et budgets citoyens de la République du Burundi.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Budget de l’État</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Budget de l’État') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Lois de finances, cadrage et budgets citoyens de la République du Burundi.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container" id="lois-finances"><div class="section-heading"><h2>Documents budgétaires</h2></div><div data-filter-area><div class="filter-bar" hidden data-controls>
      <label>Rechercher un document<input type="search" data-query></label>
      <label>Catégorie<select data-kind-filter><option value="">Toutes les catégories</option><option>Loi de finances</option><option>Cadrage</option><option>Budget citoyen</option></select></label>
      <label>Exercice<select data-year-filter><option value="">Tous les exercices</option><option>2026–2027</option><option>2025–2026</option><option>2022–2023</option></select></label>
      </div><p class="filter-count" role="status" data-count></p><ul class="document-list"><li class="document-item" id="loi-2026" data-record data-kind="Loi de finances" data-year="2026–2027">
          <div><span class="doc-kind">Loi de finances · 2026–2027</span><h3>Loi de finances n° 1/10 du 30 juin 2026</h3><p>Texte promulgué fixant le budget général de l’État pour l’exercice 2026–2027. PDF publié par la Primature.</p></div>
          <a class="download-btn" href="https://primature.gov.bi/wp-content/uploads/2026/07/budget_burundi_2026_2027.pdf" aria-label="Ouvrir le PDF — Loi de finances n° 1/10 du 30 juin 2026">Ouvrir le PDF ↗</a>
        </li>
<li class="document-item" data-record data-kind="Cadrage" data-year="2026–2027">
          <div><span class="doc-kind">Cadrage · 2026–2027</span><h3>Lettre de cadrage budgétaire</h3><p>Lettre du 14 avril 2026 et calendrier de préparation budgétaire.</p></div>
          <a class="download-btn" href="https://finances.gov.bi/wp-content/uploads/2026/04/LETTRE-DE-CADRAGE-BUDGETAIRE-MINI-TOUS-1.pdf" aria-label="Ouvrir le PDF — Lettre de cadrage budgétaire">Ouvrir le PDF ↗</a>
        </li>
<li class="document-item" data-record data-kind="Loi de finances" data-year="2025–2026">
          <div><span class="doc-kind">Loi de finances · 2025–2026</span><h3>Textes de l’exercice 2025–2026</h3><p>Repère d’archive pour les textes budgétaires de l’exercice 2025–2026.</p></div>
          
        </li>
<li class="document-item" data-record data-kind="Budget citoyen" data-year="2022–2023">
          <div><span class="doc-kind">Budget citoyen · 2022–2023</span><h3>Budget citoyen 2022–2023 et archives</h3><p>Le budget citoyen présente les recettes et les dépenses publiques dans un format accessible au grand public.</p></div>
          
        </li></ul></div></section><section id="execution" class="container content-tail">
      <h2>Exécution et archives</h2><p>Le suivi de l’exécution compare les recettes et les dépenses réalisées aux prévisions du budget voté.</p>
      <a class="btn btn-primary" href="<?= esc(site_url('pages/cloture-budgetaire.html'), 'attr') ?>">Lire le point sur la clôture 2025–2026 →</a>
      <a class="text-link" href="<?= esc(site_url('pages/publications.html'), 'attr') ?>#ptba">Consulter les PTBA →</a>
    </section>
  <?= $this->endSection() ?>
