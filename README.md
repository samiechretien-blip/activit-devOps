# TP Docker PHP/Apache

Application PHP servie par Apache : `/`, `/info.php`, `/health.php`.

## Prérequis
Docker Desktop (backend WSL 2), PowerShell.

## Lancement
    Copy-Item .env.example .env
    docker compose up -d --build
    Invoke-RestMethod http://localhost:8080/health.php

Déploiement, diagnostic, mise à jour, rollback et nettoyage : voir `docs/procedure-deploiement.md`.

Images : https://hub.docker.com/r/samiekoboyoessossolam/mon-app-php/tags
