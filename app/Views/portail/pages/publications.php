<?= $this->extend('layouts/portail') ?>

<?= $this->section('title') ?>Publications | Ministère des Finances, du Budget et de l’Économie Numérique<?= $this->endSection() ?>
<?= $this->section('description') ?>Stratégies, publications et programmes de travail et de budget annuels.<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="page-hero"><div class="container">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="<?= esc(site_url(''), 'attr') ?>">Accueil</a> / <span>Publications</span></nav>
      <h1><?= esc($fiche['title'] ?? 'Publications') ?></h1><p><?= esc(($fiche['summary'] ?? '') !== '' ? $fiche['summary'] : 'Stratégies, publications et programmes de travail et de budget annuels.') ?></p>
    </div></section>
    <?php if (!empty($fiche['body'])): ?>
      <section class="section container"><p><?= nl2br(esc($fiche['body'])) ?></p></section>
    <?php endif ?>

    <section class="section container">
      <div class="section-heading"><h2>Documents et programmes</h2></div>
      <div class="topic-grid">
        <article id="strategies"><h3>Documents sur les stratégies</h3><p>Les stratégies présentent les orientations et les objectifs qui guident les programmes publics.</p></article>
        <article id="planification"><h3>Planification et programmation</h3><p>Cette rubrique couvre le Plan national de développement, les programmes d’investissements publics et la programmation budgétaire pluriannuelle.</p><a class="text-link" href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#lois-finances">Consulter le cadrage budgétaire →</a></article>
        <article id="ptba"><h3>Plans de travail et de budget annuels</h3><p>Un PTBA présente les activités prévues pour l’exercice et les ressources nécessaires à leur réalisation.</p><a class="text-link" href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#execution">Voir le suivi budgétaire →</a></article>
      </div>
    </section>
  <?php if ($documents !== [] || $extraPages !== []): ?>
<section class="section container">
  <?php foreach (['Documents publiés' => $documents, 'Pages complémentaires' => $extraPages] as $label => $items): ?>
    <?php if ($items === []) { continue; } ?>
    <div class="section-heading"><h2><?= esc($label) ?></h2></div>
    <ul class="document-list">
      <?php foreach ($items as $item): ?>
        <li class="document-item"><div>
          <h3><a href="<?= esc(\App\Modules\Site\Models\Content::publicUrl($item), 'attr') ?>"><?= esc($item['title']) ?></a></h3>
          <p><?= esc($item['summary']) ?></p>
        </div></li>
      <?php endforeach ?>
    </ul>
  <?php endforeach ?>
</section>
<?php endif ?>
<?= $this->endSection() ?>
