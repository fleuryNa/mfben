# Portail institutionnel MFBEN

## Installation ou mise à jour
 Pour une nouvelle installation, copiez le modèle `env` vers `.env` et renseignez les paramètres du serveur.

- **Base existante** : sauvegarder la base et conserver le fichier `.env` du serveur. Déployer les fichiers applicatifs, puis lancer `php spark migrate` à la racine du projet. Les comptes et contenus existants sont conservés.
- **Base vide** : sélectionner une base MySQL ou MariaDB dans phpMyAdmin et importer `database/mfben_base.sql`. Renseigner les paramètres `database.default.*` du fichier `.env`, puis lancer `php spark migrate` pour vérifier l’état des migrations. Le fichier SQL contient le schéma complet et les profils initiaux. Effectuer l’import uniquement sur une base vide.
- Activer `portal.databaseEnabled = true` dans `.env`. Pour créer le premier compte de la base, exécuter `php spark mfben:creer-admin identifiant`. Le mot de passe est généré et affiché une seule fois. L’entrée du back-office se trouve à `/admin/login`.
- Sur cPanel, faire pointer le domaine vers `public/` et employer le même PHP pour le site et les commandes Spark. Le fichier `.env` et la base SQL restent hors de la racine publique.

## Pages et ressources

Dans **Gestion du portail → Pages**, choisir la rubrique de rattachement. Sa fiche publiée fournit le titre, l’introduction et un texte éditorial affiché avant les sections existantes. Une fiche sans rubrique produit une page complémentaire autonome. En l’absence de fiche publiée, la rubrique affiche son contenu initial.

Chaque page peut afficher jusqu’à 30 ressources associées. Un document, un lien ou une actualité peut être réutilisé par plusieurs pages. La relation est portée par `portal_page_resources`. Les clés étrangères retirent automatiquement les associations quand un contenu est supprimé. Seuls les contenus publiés sont accessibles depuis cette section et la recherche publique.

## Comptes et permissions

| Profil | Accès |
|---|---|
| Administrateur | Gestion des comptes, journal, édition, publication, retrait et suppression |
| Éditeur | Création et modification des brouillons |
| Auditeur | Consultation du journal |

Dans **Administration → Profils**, créez un profil, choisissez ses permissions puis affectez-le à un compte dans **Administration → Utilisateurs**. Le code du profil sert de référence et reste fixe après sa création. Les permissions d’administration restent attachées au profil Administrateur. Vous pouvez supprimer un profil personnalisé lorsque tous ses utilisateurs ont été réaffectés.

Dans **Administration → Utilisateurs**, vous pouvez créer un compte, modifier son profil ou son état, réinitialiser son mot de passe et le supprimer. Le compte connecté et le dernier administrateur actif bénéficient de protections contre la suppression. Un changement de mot de passe, de profil ou d’état révoque les sessions du compte concerné. Une modification des permissions d’un profil prend effet dès la requête suivante.

Les comptes et profils utilisent les tables `backoffice_users`, `backoffice_profiles`, `backoffice_permissions` et `backoffice_profile_permissions`. Ces tables figurent déjà dans la base fournie `mfben_base (2).sql`. Sur une installation existante, conservez votre base et votre fichier `.env`. La connexion fonctionne aux adresses `/admin/login` et `/login`.

Pour intégrer les archives de l’ancien site, voir [IMPORT_WORDPRESS.md](IMPORT_WORDPRESS.md).

## Adresses sans index.php

Dans le fichier `.env` existant, définissez `app.indexPage = ''` si cette option est déjà renseignée. Donnez à `app.baseURL` l’adresse du site suivie de `/`. Sur Apache ou cPanel, activez `mod_rewrite`, autorisez le fichier `public/.htaccess` et faites pointer le domaine vers `public/`. Ouvrez ensuite `/admin/login`.

## Mot de passe oublié

1. Exécutez `php spark migrate` avec la base du projet configurée dans `.env`.
2. Renseignez les paramètres `email.*` du modèle `env` dans votre fichier `.env`. Utilisez le port et le chiffrement prescrits par votre fournisseur SMTP. En production, configurez `app.baseURL` avec l’adresse HTTPS du site.
3. Dans **Administration → Utilisateurs**, renseignez l’adresse e-mail de récupération de chaque compte concerné.
4. Depuis `/admin/login`, cliquez sur **Mot de passe oublié ?** et saisissez l’identifiant du compte. Le lien de réinitialisation est valable 30 minutes et utilisable une fois.

Un administrateur peut définir un nouveau mot de passe depuis la fiche d’un compte dépourvu d’adresse de récupération. Pour le compte de secours configuré dans `.env`, remplacez `portal.adminPasswordHash` avec un nouveau hash généré via `password_hash()`.

## Accueil du portail

- **Gestion du portail → Pages**. Sélectionnez « Accueil » pour modifier le titre, l’introduction, le texte et les ressources associées.
- **Carrousel de l’accueil**. Créez une entrée par image. Le titre et le résumé servent de légende. Les huit premières images publiées sont affichées selon leur rang. En l’absence de publication, le carrousel utilise les photos du modèle.
- **Ministre et missions**. Renseignez le nom, la fonction, l’adresse du portrait et les missions. La première fiche publiée selon le rang est affichée. Les informations initiales du modèle servent de contenu par défaut.
- **Actualités, Publications, Vidéos et Liens utiles**. Les contenus publiés alimentent les sections de l’accueil selon leur rang d’affichage.

## Navigation et listes du back-office

Dans le menu **Gestion du portail**, chaque type de contenu ouvre sa propre liste. **Pages du site** propose une entrée pour chaque rubrique éditable et une liste pour les pages complémentaires. Lors de la création depuis une rubrique, la fiche y est rattachée automatiquement.

Les listes du portail, les profils, les utilisateurs et le journal utilisent DataTables pour la recherche, le tri et la pagination. **Nouveau** ouvre un formulaire en fenêtre modale. Le menu **Actions** regroupe les opérations disponibles selon les permissions. Une fenêtre de confirmation précède la suppression.
