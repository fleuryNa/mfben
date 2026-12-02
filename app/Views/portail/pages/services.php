<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Services aux usagers | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Accédez aux organismes publics et aux ressources pour vos démarches.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Services aux usagers</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Services aux usagers') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Accédez aux organismes publics et aux ressources pour vos démarches.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container"><div class="section-heading"><h2>Institutions et démarches</h2></div><div class="partner-grid"><a class="partner-card" href="https://www.obr.bi/"><span class="partner-mark">OBR</span><span><strong>Office Burundais des Recettes</strong><small>Fiscalité et douanes</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.brb.bi/"><span class="partner-mark">BRB</span><span><strong>Banque de la République du Burundi</strong><small>Monnaie et secteur bancaire</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.insbu.bi/"><span class="partner-mark">INSBU</span><span><strong>Institut National de la Statistique du Burundi</strong><small>Statistiques nationales</small></span><span aria-hidden="true">↗</span></a><a class="partner-card" href="https://www.arct.gov.bi/"><span class="partner-mark">ARCT</span><span><strong>Agence de Régulation et de Contrôle des Télécommunications</strong><small>Télécommunications</small></span><span aria-hidden="true">↗</span></a></div></section><section class="container content-tail"><h2>Contacter le ministère</h2><p>Retrouvez les coordonnées publiées par le ministère.</p><a class="btn btn-primary" href="<?= esc(site_url('pages/contact.html'), 'attr') ?>">Consulter les coordonnées <span aria-hidden="true">→</span></a></section>
  <?= $this->endSection() ?>
