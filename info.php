<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations</title>
  <style>body{font-family:Arial;margin:3rem;line-height:1.5}</style>
</head>
<body>
  <h1>Informations sur l’application</h1>
  <ul>
    <li>Nom : tp-docker-php</li>
    <li>Version : <?= htmlspecialchars($version) ?></li>
    <li>Technologie : PHP <?= phpversion() ?> avec Apache</li>
    <li>Contrôle de santé : <a href="health.php">health.php</a></li>
  </ul>
  <p><a href="index.php">Retour à l’accueil</a></p>
</body>
</html>
