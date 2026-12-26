Dans ce TP, j'ai installé WSL 2 et Docker Desktop sur Windows, puis j'ai manipulé des images et des conteneurs avec Alpine et Nginx. J'ai ensuite conteneurisé une application PHP servie par Apache, avec une page d'informations et un contrôle de santé. J'ai créé les versions 1.0.0 et 1.1.0, je les ai publiées sur Docker Hub, puis j'ai effectué un retour à la version 1.0.0.

J'ai rencontré plusieurs difficultés. Le nom d'utilisateur en majuscules empêchait l'envoi des images, et je l'ai corrigé en l'écrivant en minuscules. La principale erreur a été de laisser le texte « test bind mount » dans le code : il s'est retrouvé dans mes images. J'ai dû corriger le fichier, reconstruire les deux versions, les republier et refaire le déploiement.

J'ai compris qu'avec un bind mount, une modification est visible sans reconstruire l'image, ce qui est pratique pour le développement. Avec COPY, le code est intégré à l'image, donc une nouvelle construction est nécessaire. J'ai aussi compris que le rollback permet de revenir rapidement à une version précédente en cas de problème, grâce à des tags précis.

La prochaine fois, je vérifierai mon code avant de construire une image et j'avancerai une commande à la fois, en lisant bien chaque résultat.

Ce TP m'a aussi appris à vérifier l'état d'un conteneur avant de le considérer comme prêt.
