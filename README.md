# Mon blog Symfony

J'ai fait ce blog pour l'évaluation back-end Symfony.
On peut lire des articles, créer un compte et écrire ses propres articles.

## Ce qu'il faut

- PHP 8.4
- Composer
- MySQL
- Symfony CLI

## Installation

```bash
git clone https://github.com/yalouuu/CDA-Back-Symfony.git
cd CDA-Back-Symfony
composer install
```

## Base de données

Créer un fichier `.env.local` et mettre son mot de passe MySQL :

```
DATABASE_URL="mysql://root:MOT_DE_PASSE@127.0.0.1:3306/blog?serverVersion=26.10.0&charset=utf8mb4"
```

Puis lancer :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

La dernière commande vide la base, puis ajoute des articles, des catégories et ces comptes de test :

- admin : admin@example.com / admin1234
- alice : alice@example.com / alice1234
- bob : bob@example.com / bob12345

## Lancer le site

```bash
symfony serve
```

## Ce qui est fait

- Inscription, connexion et déconnexion
- Liste des articles et page d'un article
- Filtre par catégorie
- Création d'un article
- Modification et suppression d'un article par son auteur ou par un admin
- Page « Mes articles »
- Navbar et messages Toast

## Ce qui n'est pas fini

- Gérer les catégories avec le compte admin

## Tester les droits

- Sans être connecté, aller sur `/article/nouveau` ou `/mes-articles` : on arrive sur la page de connexion.
- Se connecter avec alice : « Mes articles » montre seulement ses articles.
- Avec alice, ouvrir un article d'alice : les boutons « Modifier » et « Supprimer » sont affichés.
- Avec alice, ouvrir un article de bob : les boutons ne sont pas affichés.
- Toujours sur l'article de bob, ajouter `/modifier` à la fin de l'adresse : erreur 403, accès refusé.
- Se connecter avec admin : on peut modifier et supprimer tous les articles.
- Créer un compte avec l'inscription : il a toujours le rôle ROLE_USER, jamais admin.