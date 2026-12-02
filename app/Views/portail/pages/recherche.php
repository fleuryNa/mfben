<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Recherche | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Recherchez une page, une actualité ou un document publié sur le portail du ministère.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Recherche</span></nav>
      <h1>Recherche</h1><p>Recherchez une page, une actualité ou un document publié sur le portail du ministère.</p>
    </div></section>
    <section class="section container search-page">
      <form class="search-form" id="siteSearchForm" action="<?= esc(site_url('pages/recherche.html'), 'attr') ?>">
        <label for="search-query">Mot-clé ou exercice budgétaire</label>
        <div><input type="search" id="search-query" name="q" required placeholder="Ex. loi 2026"><button class="btn btn-primary" type="submit">Rechercher</button></div>
      </form>
      <p id="searchStatus" role="status"></p><ul class="document-list" id="searchResults"></ul>
      <noscript><p>Activez JavaScript pour rechercher dans le template ou consultez les rubriques du menu.</p></noscript>
      </section>
  <?= $this->endSection() ?>
