<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Réglementation | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Accédez aux lois, décrets, arrêtés et ordonnances publiés par le ministère.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Réglementation</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Réglementation') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Accédez aux lois, décrets, arrêtés et ordonnances publiés par le ministère.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container" id="textes"><div class="section-heading"><h2>Textes législatifs et réglementaires</h2></div><div data-filter-area><div class="filter-bar" hidden data-controls>
      <label>Rechercher dans la liste<input type="search" data-query></label>
      <label>Catégorie<select data-kind-filter><option value="">Toutes les catégories</option><option>Loi</option><option>Décret</option><option>Arrêté</option><option>Ordonnance</option></select></label>
      
      </div><p class="filter-count" role="status" data-count></p><ul class="document-list"><li class="document-item" data-record id="lois" data-kind="Loi" data-year="">
          <div><span class="doc-kind">Loi</span><h3>Lois</h3><p>Lois de finances, lois modificatives et autres textes législatifs.</p><a class="text-link" href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#lois-finances">Voir les lois de finances →</a></div>
          
        </li>
<li class="document-item" data-record id="decrets" data-kind="Décret" data-year="">
          <div><span class="doc-kind">Décret</span><h3>Décrets et actes réglementaires</h3><p>Cette rubrique rassemble les décrets et les textes pris pour préciser l’application des lois.</p></div>
          
        </li>
<li class="document-item" data-record id="arretes" data-kind="Arrêté" data-year="">
          <div><span class="doc-kind">Arrêté</span><h3>Arrêté portant création du comité de cadrage macroéconomique et budgétaire</h3><p>Arrêté n° 120/PM/008 du 3 juillet 2023.</p></div>
          
        </li>
<li class="document-item" data-record id="ordonnances" data-kind="Ordonnance" data-year="">
          <div><span class="doc-kind">Ordonnance</span><h3>Ordonnance sur les modalités d’application de l’article 127</h3><p>Ordonnance ministérielle n° 540/970 du 24 janvier 2025.</p></div>
          
        </li></ul></div></section>
  <?= $this->endSection() ?>
