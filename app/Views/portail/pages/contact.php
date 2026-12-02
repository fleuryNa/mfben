<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Contact | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Coordonnées publiques du Ministère des Finances, du Budget et de l’Économie Numérique.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Contact</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Contact') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Coordonnées publiques du Ministère des Finances, du Budget et de l’Économie Numérique.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container"><div class="section-heading"><h2>Coordonnées</h2></div><div class="topic-grid contact-topics">
        <article><h3>Courriel</h3><a href="mailto:finances@finances.gov.bi">finances@finances.gov.bi</a></article>
        <article><h3>Téléphone</h3><a href="tel:+25722222775">+257 22 22 27 75</a></article>
        <article><h3>Adresse postale</h3><p>Building des Finances<br>B.P. 1830, Bujumbura, Burundi</p></article>
      </div><p>Coordonnées figurant dans la <a class="text-link" href="https://finances.gov.bi/wp-content/uploads/2026/04/LETTRE-DE-CADRAGE-BUDGETAIRE-MINI-TOUS-1.pdf">lettre de cadrage budgétaire du 14 avril 2026</a>.</p></section>
  <?= $this->endSection() ?>
