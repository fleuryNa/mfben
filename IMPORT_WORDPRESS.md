# Reprendre l’ancien WordPress dans MFBEN

L’import a été préparé à partir de la sauvegarde SQL `financjdaf_dbwp` du 15 avril 2026. La base cible est celle du projet MFBEN. Les comptes, les permissions et les contenus déjà saisis dans MFBEN sont conservés.

## Base existante

1. Sauvegardez la base MFBEN et conservez le fichier `.env`.
2. Déployez les fichiers PHP du projet livré. Avec le fichier `.env` configuré sur votre base MFBEN, lancez `php spark migrate` depuis le dossier qui contient `spark`.
3. Dans phpMyAdmin, sélectionnez cette même base MFBEN et importez **`database/wordpress_import_public.sql`**. L’utilisateur d’import doit pouvoir créer des tables et des tables temporaires. Depuis un terminal, l’équivalent est `mysql -u UTILISATEUR -p NOM_BASE < database/wordpress_import_public.sql`.
4. Vérifiez `portal.databaseEnabled = true` dans `.env`. Ouvrez les pages **Actualités**, **Budget**, **Réglementation** et **Publications** et descendez jusqu’à **Archives du ministère**.

## Base vide

Importez d’abord `database/mfben_base.sql`, puis `database/wordpress_import_public.sql` dans la même base. Configurez `.env` et créez le premier administrateur selon `MISE_EN_SERVICE.md`.

## Modèle de données

| Table | Rôle |
|---|---|
| `portal_contents` | Texte éditorial et fiches de documents compatibles avec le back-office existant |
| `portal_wp_archive` | Identifiant WordPress, rubrique de classement et ancienne adresse des articles |
| `portal_wp_categories` | Catégories d’origine |
| `portal_wp_content_categories` | Relation plusieurs-à-plusieurs entre contenus et catégories WordPress |
| `portal_page_resources` | Réutilisation de la table existante pour relier aussi les articles à leurs documents |

L’import ajoute 825 entrées éditoriales classées par rubrique, 6 pages complémentaires, 520 références de fichiers et 587 liens entre contenus et documents. Il conserve les dates des contenus. Les URL historiques des articles peuvent rediriger vers MFBEN lorsque le domaine et les requêtes sont routés vers `public/`. Les fiches restent éditables dans le module **Gestion du portail**. Les catégories WordPress historiques sont consultables par recherche et conservées en base. Leur édition reste distincte du champ Catégorie du CRUD MFBEN.

La relance de l’import ne duplique pas les lignes et ne réécrit pas les textes déjà importés. Si une fiche d’origine a été supprimée ou une relation supprimée manuellement, relancer l’import peut la réintroduire.

## Contenus et médias

Les pages WordPress à reconstruire dans le template ont été laissées hors import lorsqu’elles contenaient uniquement des shortcodes ou un contenu vide. Les textes ont été convertis en texte lisible sans exécuter le balisage WordPress. Les documents liés restent cliquables. Les mises en page, galeries et scripts de plugins ne sont pas transférés.

Les images et les documents ne sont pas présents dans l’export SQL. Le projet référence leurs URL sur `https://finances.gov.bi/wp-content/uploads/`. Pour reprendre le site sur ce même domaine, conservez ou recopiez aussi le dossier `wp-content/uploads/` à la racine publique en préservant les sous-dossiers par année et mois. Vérifiez l’ouverture des fichiers après déploiement. Les comptes WordPress, mots de passe, révisions, contenus privés, formulaires et données des extensions sont exclus.
