# Ender — démonstration web — alpha.16

Application autonome ender/demo-web, profil web. **Configuration active dans json** : paramètres, modules, services, commandes et routes. Chaque projet garde ses dépendances, ses sources et ses données.

## Démarrage

Depuis ce dossier, installer les dépendances :

    composer install

Préparer les coordonnées minimales du stockage dans .env/.env.local ou dans le processus. Dans un nouvel export, initialiser explicitement :

    php bin/console config:init --file=resources/configuration.initial.json --execute
    php bin/console config:status
    php bin/console about

La copie de développement présente sur cette machine est déjà initialisée. config:init refuse d'écraser une configuration existante.

Le fichier resources/configuration.initial.json sert uniquement au premier import. Il ne sera jamais relu au démarrage et peut être retiré après installation. Aucun fichier PHP du dossier config ne fournit de réglages au noyau.

## Modifier la configuration

    php bin/console config:status
    php bin/console config:export --file=var/configuration-edit.json

Après édition du document, utiliser la révision affichée, par exemple :

    php bin/console config:import --file=var/configuration-edit.json --expected-revision=1 --execute

Une révision périmée est refusée. L'export est privé et peut contenir les paramètres de connexion applicatifs ; il refuse un fichier de destination existant.

Les quatre backends MySQL, SQLite, JSON et YAML sont disponibles. Le backend SQL requiert ender/doctrine-dbal et son extension PDO ; YAML requiert ext-yaml. Pour changer de stockage, exporter le document, changer les coordonnées de démarrage puis l'initialiser dans la destination. La source reste conservée.

## Serveur local

    php bin/console assets:install
    php bin/console assets:publish
    php -S 127.0.0.1:8080 -t public

## Vérification et organisation

    composer test

tests/smoke.php utilise une configuration JSON temporaire et son propre autoload. Il ne modifie pas les réglages persistés de l'application.

Les profils SQL ont aussi tests/database.php : configuration SQL isolée, migrations, ORM, GsId, rendu et descente. Pour MySQL, fournir ENDER_TEST_APP_DATABASE avec un schéma dédié ender_test_*.

src contient le code ; les fabriques éventuelles sont dans src/Factory. public est la seule racine web. Les templates, traductions et assets restent des ressources. var/config et var/storage contiennent des données persistantes ; var/cache est régénérable.

[Contrat complet de configuration](../../Php-Ender-Documentation/APPLICATIONS.md) · [Validation alpha.16](../../Php-Ender-Documentation/VALIDATION-ALPHA16.md).

## Recettes et développement

Le moteur ender/recipes est installé parmi les dépendances de développement. Utiliser recipes:list, recipes:plan, recipes:apply et recipes:remove ; voir [le guide](../../Php-Ender-Documentation/RECIPES.md).

DevTool est activé pour le développement local. Son interface et sa barre utilisent **OdysseyTE**. L'historique est accessible à /_devtool sur le serveur de cette application. [Fonctions et limites](../../Php-Ender-Documentation/DEVTOOL.md).

## Contrôleurs

Cette application utilise AbstractController de FrameworkBundle. Render passe par OdysseyTE ; les services métier restent injectés par le constructeur. Les définitions correspondantes restent dans le stockage de configuration choisi.

La page [Contrôleurs](http://127.0.0.1:8080/controllers) teste Render, GenerateUrl, AddFlash, RedirectToRoute, GetFlashes, Json et le CSRF. Son formulaire effectue un POST suivi d'une redirection 303 ; le message est affiché une fois. Les sessions de cette démonstration sont des fichiers JSON dans var/storage/controller-sessions ; ce stockage et les services sont configurés dans le document applicatif. Le cookie local est prévu pour HTTP de développement.
