# Fréquences Plus
Mini-projet Laravel 12 • BTS SIO SLAM • Sujet 7

Une demande représente l'appel d'un client. Elle regroupe les prestations à réaliser. Le responsable filtre les demandes par compétence pour décider lesquelles confier à un technicien. Le sujet porte sur cette recherche. Il ne prévoit aucune table de techniciens ni d'affectations.

## 1. Démarrer sur Windows

Extraire l'archive dans un dossier de travail. Ouvrir PowerShell dans le dossier contenant `artisan` et `composer.json`. Prérequis : PHP 8.2 ou supérieur compatible avec Laravel 12, Composer 2 et les extensions habituelles de Laravel, dont mbstring, openssl, PDO et pdo_sqlite. Avec WampServer, vérifier le PHP utilisé par le terminal avec `php --ini`. Sur un poste équipé de Wamp 8.3.28 au chemin habituel, on peut sélectionner PHP pour ce terminal avec `$env:Path = "C:\wamp64\bin\php\php8.3.28;" + $env:Path`. Pour Composer, installer Composer-Setup depuis https://getcomposer.org/download/ en sélectionnant ce même php.exe si la commande manque.

Dans une copie neuve, exécuter dans l'ordre :

```powershell
php -v
composer --version
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan compte:creer mathis@example.test
php artisan serve
```

La commande de création te demande de choisir un mot de passe de 12 caractères minimum. Sa saisie reste masquée. Ouvre http://127.0.0.1:8000, puis connecte-toi avec cette adresse et ton mot de passe. Garde le serveur ouvert. Pour les commandes suivantes, utilise un second terminal dans le projet. Pour redémarrer plus tard, il suffit de relancer `php artisan serve`. SQLite stocke les données dans `database/database.sqlite`. Les vues Blade et leur CSS fonctionnent sans étape npm. Composer télécharge les dépendances lors de la première installation. Il génère aussi composer.lock, à conserver dans le dépôt après installation.

## 2. Comprendre les tables

| Table | Exemple | Rôle |
|---|---|---|
| demandes | Garage Lefèvre, 28/11/2026 | Une ligne par appel client. |
| prestations | Configurer le serveur, 120 € | demande_id indique de quelle demande dépend le travail. |
| competences | RES-N1, Réseau | Catalogue partagé. Chaque code est unique. |
| competence_prestation | un identifiant de compétence et un identifiant de prestation | Une ligne associe les deux. La clé primaire composée empêche de créer deux fois la même association. |
| users | mathis@example.test | Compte utilisé pour ouvrir une session web. |

Le garage demande l'installation d'un commutateur et la configuration d'un serveur. Ces deux prestations exigent RES-N1. La configuration exige également SYS-N1. Une compétence peut donc servir plusieurs fois et une prestation peut mobiliser plusieurs compétences.

## 3. Palier 1 — Suivre une demande de l'écran à la base

1. Le navigateur demande `GET /demandes`. Dans `routes/web.php`, la route appelle `DemandeController::index()`. Le contrôleur lit les demandes en classant la date de la plus récente à la plus ancienne. L'identifiant décroissant départage deux demandes du même jour. La vue `resources/views/demandes/index.blade.php` construit le tableau.
2. « Voir le détail » ouvre `GET /demandes/{demande}`. Laravel retrouve le modèle grâce à l'identifiant dans l'URL. Un identifiant absent donne une erreur 404. Dans `app/Models`, Demande déclare `hasMany`, Prestation déclare `belongsTo` et les deux côtés de la relation avec Competence déclarent `belongsToMany`.
3. Dans `show()`, `$demande->load('prestations.competences')` récupère les prestations ensemble puis leurs compétences ensemble. Pour une demande comportant plusieurs prestations, la boucle Blade affiche ce qui a déjà été chargé. Sans ce chargement, accéder à la collection des compétences dans la boucle peut déclencher une requête par prestation. C'est le problème N+1.
4. « Ajouter une demande » ouvre le formulaire. Le bouton Enregistrer envoie `POST /demandes`. La règle `required` exige le client et la date. `date_format:Y-m-d` valide le format envoyé par le champ HTML. `before_or_equal:today` accepte aujourd'hui et refuse demain. Le contrôleur enregistre les valeurs validées puis redirige vers le détail. Une demande neuve affiche « Aucune prestation enregistrée. ».
5. Le détail affiche le prix avec deux décimales en euros. Les exemples de prestations viennent du seeder, dans `database/seeders/DatabaseSeeder.php`.

## 4. Palier 2 — Expliquer la méthode métier

Dans `app/Models/Demande.php`, lire `necessitant` ainsi : « Je cherche les demandes pour lesquelles il existe une prestation liée à une compétence portant le code choisi. » `whereHas` exprime cette condition d'existence. Une demande correspondante reste une seule ligne, même si plusieurs de ses prestations correspondent. `orderByDesc` trie et `get()` exécute la requête puis renvoie une collection. Le mot `static` permet d'appeler la méthode sur la classe : `Demande::necessitant('RES-N1')`.

Le formulaire de filtre envoie le code dans l'URL, par exemple `/demandes?code=RES-N1`. Le contrôleur appelle la méthode. La commande définie dans `routes/console.php` appelle la même méthode et met les résultats en tableau avec `$this->table()`. Le catalogue permet de distinguer un code absent d'un code valable sans demande.

| Essai sur les données initiales | Résultat attendu, dans l'ordre |
|---|---|
| Toutes les demandes | Garage Lefèvre, Atelier Martin, Cabinet Roussel |
| RES-N1 | Garage Lefèvre (28/11/2026), Cabinet Roussel (14/11/2026) |
| SYS-N1 | Garage Lefèvre, Atelier Martin |
| SEC-N2 | Aucune demande. |
| INCONNU | Compétence inconnue. |

```powershell
php artisan demandes:competence RES-N1
php artisan demandes:competence SEC-N2
php artisan demandes:competence INCONNU
```

Les identifiants sont attribués par la base. Les numéros 18 et 11 du PDF illustrent la présentation du tableau.

## 5. Palier 3 — Comprendre la connexion

Les routes métier sont dans le groupe `auth` de `routes/web.php`. Ouvre directement `/demandes/create` dans une fenêtre privée pour observer la redirection vers `/connexion`. `SessionController` utilise `Auth::attempt` pour vérifier l'adresse et le mot de passe. Le compte a été créé avec un mot de passe haché. Après connexion, le contrôleur renouvelle l'identifiant de session et te ramène sur la page demandée. La déconnexion invalide la session. Les formulaires qui modifient l'état contiennent `@csrf`, le jeton vérifié par Laravel.

Le PDF renvoie au code d'authentification du cadre commun. Ce document était absent des pièces disponibles. Cette réalisation utilise l'authentification de session native de Laravel. Si le professeur impose son code exact, comparer ce palier avec son document avant le rendu.

## 6. Palier 4 — Pourquoi la cascade s'arrête aux compétences

Depuis le détail, le formulaire envoie une requête DELETE grâce à `@method('DELETE')`. Le contrôleur appelle `$demande->delete()`. Deux clés étrangères avec `cascadeOnDelete()` dans la migration assurent la suite. La suppression de la demande entraîne celle de ses prestations. La suppression des prestations enlève les lignes correspondantes dans competence_prestation. La compétence est le parent du lien et reste dans le catalogue. J'ai choisi la cascade en base pour que cette règle s'applique également si une suppression provient d'une autre interface.

Exemple : supprimer Garage Lefèvre retire ses deux prestations. Filtrer ensuite sur RES-N1 renvoie toujours Cabinet Roussel. Le filtre SYS-N1 renvoie toujours Atelier Martin.

## 7. Vérifier le résultat

```powershell
php artisan route:list
php tests/verifier.php
```

Le script refait les migrations sur une base SQLite en mémoire, vérifie le tri, les messages Artisan et les cascades. Les manipulations suivantes complètent les contrôles côté navigateur :

| Action | Observation attendue |
|---|---|
| Ouvrir une URL métier en navigation privée | La connexion apparaît. Après identification, la page demandée s'ouvre. |
| Filtrer RES-N1 et lancer la commande correspondante | Les numéros, clients, dates et leur ordre coïncident. |
| Ouvrir le garage | Deux prestations avec leurs prix. La configuration du serveur affiche deux compétences. |
| Créer une demande à la date du jour | Son détail s'ouvre. Elle apparaît dans la liste. |
| Essayer demain | Le navigateur bloque la date. Pour tester aussi PHP, retirer temporairement l'attribut max du champ dans l'inspecteur puis envoyer demain. Le serveur affiche « La date ne peut pas être future. ». |
| Supprimer le garage sur la base de démonstration | Les autres demandes et les trois compétences restent visibles. |
| Se déconnecter et rouvrir /demandes | Le site demande une nouvelle connexion. |

## 8. Présenter en cinq minutes

| Temps | Manipulation et idée à expliquer |
|---|---|
| 0:00–0:40 | Présenter le problème du responsable, se connecter et montrer les demandes triées. |
| 0:40–1:40 | Ouvrir le garage. Montrer les deux prestations et expliquer les clés étrangères avec la compétence réseau partagée. |
| 1:40–2:25 | Ajouter une demande datée d'aujourd'hui. Expliquer le refus de demain et montrer la règle dans le contrôleur. |
| 2:25–3:35 | Filtrer RES-N1 sur le site, lancer la commande, puis ouvrir la méthode commune. Expliquer pourquoi le garage apparaît une fois. |
| 3:35–4:25 | Supprimer le garage dans le jeu de démonstration. Refaire le filtre et montrer que Cabinet Roussel utilise encore RES-N1. |
| 4:25–5:00 | Se déconnecter, montrer la protection de la liste et conclure sur l'utilité pour le responsable technique. |

## 9. GitHub et Moodle

L'archive contient les sources et un fichier `historique.bundle`. Pour récupérer un vrai dépôt Git avec les commits des paliers et le tag `rendu`, ouvrir PowerShell dans le dossier qui contient le bundle puis exécuter :

```powershell
git clone historique.bundle frequences-plus-git
cd frequences-plus-git
git log --oneline --decorate
git tag --list rendu
```

Créer un dépôt GitHub vide depuis ton compte. Remplacer TON-COMPTE par ton identifiant et adapter le nom si nécessaire. Depuis la copie clonée, utiliser :

```powershell
git remote set-url origin https://github.com/TON-COMPTE/frequences-plus.git
git push -u origin main
git push origin rendu
```

Vérifier sur GitHub que le tag rendu est visible et que l'enseignant a accès au dépôt, puis déposer son URL sur Moodle. Si tu modifies les sources après le clonage, le tag fourni continue de désigner la version livrée dans l'archive. Vérifie la révision à rendre avant publication.

