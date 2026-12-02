# MFBEN

Pour installer ou mettre à jour le portail et ses permissions, consultez [MISE_EN_SERVICE.md](MISE_EN_SERVICE.md).
## Installation locale

1. Installez PHP 8.2 ou supérieur avec les extensions intl et mbstring, puis Composer.
2. Dans le dossier `mfben`, exécutez `composer install --no-dev`.
3. Avec le virtual host existant `mfben.local`, configurez la racine web sur `mfben/public`.
   Pour utiliser le serveur local CodeIgniter, définissez `app.baseURL = 'http://localhost:8080/'`
   dans `.env`, puis lancez `php spark serve`.
4. Ouvrez l’adresse configurée pour consulter le portail. Le tableau de bord est accessible à
   l’adresse `/index.php/admin`, ou `/admin` avec la réécriture d’URL.

Le serveur PHP doit pouvoir écrire dans `writable/`. Le portail affiche les vues du template tant que la gestion en base est désactivée. La carte, les vidéos, les liens externes
et certaines dépendances AdminLTE nécessitent Internet.

## Organisation du projet

- Le module Site affiche les pages publiques via `app/Modules/Site/Controllers/Portal.php`.
- Le layout public est dans `app/Views/layouts/portail.php`. Les pages et les éléments partagés
  résident dans `app/Views/portail/`. Les ressources HTML5 sont dans `public/assets/portail/`.
- Le module Dashboard affiche `app/Views/welcome_message.php`. Le layout
  `app/Views/layouts/admin.php` inclut le header, la navbar, la sidebar, le footer et les scripts
  de `app/Views/admin/partials/`.
- Les routes internes utilisent `site_url()` et les ressources locales `base_url()`.
- Le module Site possède ses propres routes groupées, contrôleurs, filtre d’accès et modèle.
  Les rubriques se trouvent sous **Gestion du portail** dans la barre latérale AdminLTE.

## Gestion éditoriale et accès

Le guide [MISE_EN_SERVICE.md](MISE_EN_SERVICE.md) décrit la base, la mise à jour, la création du premier administrateur et la gestion des pages et des ressources.

Le portail public et l’administration AdminLTE disposent chacun de leur mise en page. Dans le back-office, l’éditeur prépare les brouillons, l’administrateur gère les comptes et la publication, et l’auditeur consulte le journal des accès.

# CodeIgniter 4 Framework

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds the distributable version of the framework.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Contributing

We welcome contributions from the community.

Please read the [*Contributing to CodeIgniter*](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) section in the development repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

## Crédits

- Panorama de Bujumbura et du lac Tanganyika par Tequendamia (attribution indiquée par Wikimedia Commons), domaine public. L’image a été redimensionnée et encodée en WebP. https://commons.wikimedia.org/wiki/File:Bujumbura.JPG
- Images des actualités reprises du template d’origine et hébergées localement. Elles illustrent les sujets. Sources Unsplash, identifiants photo-1554224155-6726b3ff858f, photo-1521737711867-e3b97375f902 et photo-1516321318423-f06f85e504b3.
- Références institutionnelles et publications de finances.gov.bi, datées selon les pages sources.
- Vue de Gitega par Elniyo et plage de Bujumbura par Macabe5387, Wikimedia Commons, CC BY-SA 4.0. Les images locales ont été redimensionnées et réencodées sous la même licence. https://commons.wikimedia.org/wiki/File:View_de_Gitega.jpg • https://commons.wikimedia.org/wiki/File:Beach_in_Bujumbura.jpg • https://creativecommons.org/licenses/by-sa/4.0/
- Portrait du Dr Alain Ndikumana publié par la Présidence de la République du Burundi. https://presidence.gov.bi/gouvernement/
- Vidéo et miniature : Iga News sur YouTube. https://www.youtube.com/watch?v=dvl1PySGm_U
- Carte et données © les contributeurs d’OpenStreetMap. https://www.openstreetmap.org/copyright

