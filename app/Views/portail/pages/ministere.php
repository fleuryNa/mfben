<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Le ministère | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Finances publiques, budget de l’État et transformation numérique.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Le ministère</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Le ministère') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Finances publiques, budget de l’État et transformation numérique.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="container minister-page"><aside class="minister-card" id="ministre" aria-labelledby="minister-name">
    <img src="<?= esc(base_url('assets/portail/images/ministre.webp'), 'attr') ?>" width="700" height="661" loading="lazy" alt="Portrait du Dr Alain Ndikumana">
    <div><p class="doc-kind">Le ministre</p><h2 id="minister-name">Dr Alain Ndikumana</h2>
    <p>Ministre des Finances, du Budget et de l’Économie Numérique</p>
    <a class="text-link" href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#cabinet">Le cabinet du ministre →</a></div>
    </aside></section><section class="section container" id="missions"><div class="section-heading"><h2>Missions et attributions</h2></div><div class="topic-grid">
      <article><h3>Finances publiques</h3><p>Conduire la politique financière et coordonner le suivi des opérations du Trésor.</p></article>
      <article><h3>Budget de l’État</h3><p>Préparer le budget, suivre son exécution et mettre les documents budgétaires à disposition du public.</p></article>
      <article><h3>Économie numérique</h3><p>Promouvoir les infrastructures et les technologies numériques.</p></article>
      </div></section><section class="container content-tail" id="cabinet">
      <h2>Cabinet du ministre</h2>
      <p>Le cabinet accompagne le ministre dans la conduite de ses dossiers et le suivi des priorités du ministère.</p>
      <a class="btn btn-primary" href="<?= esc(site_url('pages/contact.html'), 'attr') ?>">Coordonnées du ministère →</a>
    </section>
  <?= $this->endSection() ?>
