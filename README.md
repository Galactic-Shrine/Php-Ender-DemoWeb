# Ender — démonstration web

Application autonome **ender/demo-web**, profil **web**. Ses dépendances, son espace de noms App et ses données lui appartiennent.

## Démarrage

Depuis ce dossier :

    composer install
    php bin/console about
    composer test

Pour servir l'application :

    php bin/console assets:install
    php -S 127.0.0.1:8080 -t public

## Organisation

- public/index.php : entrée HTTP lorsque le profil en dispose.
- bin/console : entrée CLI commune.
- src/Kernel.php : noyau propre à l'application.
- config/packages/ : paramètres ; config/services.php : services ; config/routes.php et config/routes/ : routes pour les profils HTTP.
- config/bundles.php : modules Ender explicitement activés par environnement.
- src/Controller, Service, Repository, Entity et Command : responsabilités séparées, selon les besoins du profil.
- templates et translations : vues Odyssey et catalogues JSON pour les applications web.
- assets : sources ; public/assets : copie installée avec assets:install.
- var/cache et var/log : données d'exécution ; var/storage : données persistantes à conserver.
- tests/smoke.php : vérifications propres au projet, sans dépendance au projet QualityAssurance.

La configuration PHP est active par défaut. Un fichier packages, services ou routes peut être remplacé par son équivalent .yaml/.yml avec ext-yaml ; ne pas conserver deux formats pour le même nom. Les services YAML utilisent une déclaration class/arguments explicite. Il ne s'agit pas de la syntaxe complète de Symfony DI et aucun autowiring implicite n'est activé.

[Architecture et configuration](../../Php-Ender-Documentation/APPLICATIONS.md). Les versions des dépendances sont conservées dans composer.lock. Les dépôts path locaux ne ciblent que les composants requis.
