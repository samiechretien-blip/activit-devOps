# Procédure de déploiement

## Lancement
    Copy-Item .env.example .env
    docker compose up -d --build
    docker compose ps

## Diagnostic
    docker compose ps
    docker compose logs --tail 30 web
    docker inspect (docker compose ps -q web) --format "{{json .State.Health}}"
    Invoke-RestMethod http://localhost:8080/health.php

## Mise à jour vers 1.1.0 (après modification du code)
    $env:APP_VERSION="1.1.0"
    docker compose up -d --build

## Rollback vers 1.0.0 (sans reconstruction)
    $env:APP_VERSION="1.0.0"
    docker compose up -d --no-build

`--no-build` évite de reconstruire 1.0.0 à partir du code plus récent.
Si l'image n'est plus en local, la télécharger depuis le registre puis la renommer :

    docker pull <utilisateur>/mon-app-php:1.0.0
    docker tag <utilisateur>/mon-app-php:1.0.0 mon-app-php:1.0.0

## Identifier l'image exécutée
    docker inspect (docker compose ps -q web) --format "{{.Config.Image}} | {{.Image}}"

## Nettoyage
    docker compose down
    Remove-Item Env:APP_VERSION
    docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
