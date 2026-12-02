<a class="skip-link" href="#contenu">Aller au contenu</a>
  <div class="sticky-masthead">
  <div class="topline"><div class="container top-inner">
    <span>République du Burundi</span>
    <div><a href="<?= esc(site_url('pages/contact.html'), 'attr') ?>">Contact</a><a href="<?= esc(site_url(''), 'attr') ?>#liens-utiles">Liens utiles</a>
      <button type="button" id="contrastBtn" class="contrast" aria-pressed="false">Contraste</button></div>
  </div></div>
  <header class="site-header"><div class="container header-inner">
    <a class="brand" href="<?= esc(site_url(''), 'attr') ?>">
      <img class="brand-mark" src="<?= esc(base_url('assets/portail/embleme-burundi.png'), 'attr') ?>" width="52" height="52" alt="">
      <span class="brand-copy"><strong>Ministère des Finances</strong><span>du Budget et de l’Économie Numérique</span></span>
    </a>
    <button type="button" class="menu-toggle" id="menuToggle" aria-controls="mainNav" aria-expanded="false">Menu</button>
    <nav class="main-nav" id="mainNav" aria-label="Navigation principale">
      <a href="<?= esc(site_url(''), 'attr') ?>"<?= $page === 'index' ? ' class="active" aria-current="page"' : '' ?>>Accueil</a>
      <details class="nav-group<?= in_array($page, ['ministere'], true) ? ' nav-group-current' : '' ?>"><summary>Le Ministère</summary><div class="nav-submenu"><a href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>"<?= $page === 'ministere' ? ' class="active" aria-current="page"' : '' ?>>Présentation générale</a><a href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#missions">Missions</a><a href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#ministre">Le Ministre</a><a href="<?= esc(site_url('pages/ministere.html'), 'attr') ?>#cabinet">Cabinet</a></div></details>
      <details class="nav-group<?= in_array($page, ['budget'], true) ? ' nav-group-current' : '' ?>"><summary>Budget</summary><div class="nav-submenu"><a href="<?= esc(site_url('pages/budget.html'), 'attr') ?>"<?= $page === 'budget' ? ' class="active" aria-current="page"' : '' ?>>Budget de l’État</a><a href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#lois-finances">Lois de finances</a><a href="<?= esc(site_url('pages/budget.html'), 'attr') ?>#execution">Exécution et archives</a></div></details>
      <details class="nav-group<?= in_array($page, ['reglementation'], true) ? ' nav-group-current' : '' ?>"><summary>Réglementation</summary><div class="nav-submenu"><a href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>"<?= $page === 'reglementation' ? ' class="active" aria-current="page"' : '' ?>>Tous les textes</a><a href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>#decrets">Décrets</a><a href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>#lois">Lois</a><a href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>#arretes">Arrêtés</a><a href="<?= esc(site_url('pages/reglementation.html'), 'attr') ?>#ordonnances">Ordonnances</a><a href="<?= esc(site_url('pages/publications.html'), 'attr') ?>#strategies">Documents sur les stratégies</a><a href="<?= esc(site_url('pages/publications.html'), 'attr') ?>#ptba">PTBA</a></div></details>
      <details class="nav-group<?= in_array($page, ['publications'], true) ? ' nav-group-current' : '' ?>"><summary>Publications</summary><div class="nav-submenu"><a href="<?= esc(site_url('pages/publications.html'), 'attr') ?>"<?= $page === 'publications' ? ' class="active" aria-current="page"' : '' ?>>Toutes les publications</a><a href="<?= esc(site_url('pages/publications.html'), 'attr') ?>#planification">Planification et programmation</a></div></details>
      <details class="nav-group<?= in_array($page, ['actualites', 'actualite-detail', 'cloture-budgetaire', 'marche-numerique'], true) ? ' nav-group-current' : '' ?>"><summary>Actualités</summary><div class="nav-submenu"><a href="<?= esc(site_url('pages/actualites.html'), 'attr') ?>"<?= $page === 'actualites' ? ' class="active" aria-current="page"' : '' ?>>Toutes les actualités</a><a href="<?= esc(site_url('pages/actualites.html'), 'attr') ?>#videos">Vidéos</a></div></details>
      <a href="<?= esc(site_url('pages/contact.html'), 'attr') ?>"<?= $page === 'contact' ? ' class="active" aria-current="page"' : '' ?>>Contact</a>
      <a class="nav-search<?= $page === 'recherche' ? ' active' : '' ?>"<?= $page === 'recherche' ? ' aria-current="page"' : '' ?> href="<?= esc(site_url('pages/recherche.html'), 'attr') ?>">Recherche</a>
    </nav>
  </div>
  <nav class="container domaines-ministere" aria-label="Domaines du ministère">
    <a href="<?= esc(site_url('pages/publications.html'), 'attr') ?>">Finances publiques</a>
    <a href="<?= esc(site_url('pages/budget.html'), 'attr') ?>">Budget</a>
    <a href="<?= esc(site_url('pages/services.html'), 'attr') ?>">Économie numérique</a>
  </nav></header>
  </div>
