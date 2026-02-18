<?php require_once __DIR__.'/db.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Espace Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style> body{font-family:system-ui,sans-serif;margin:2rem;} .card{border:1px solid #ddd;padding:1rem;border-radius:8px;max-width:640px;} </style>
</head>
<body>
  <h2>Espace Admin</h2>
  <div class="card">
    <p>Connecté en tant que <strong><?= htmlspecialchars(current_user()['username']) ?></strong>
    (rôle: <?= htmlspecialchars(current_user()['role']) ?>)</p>
    <ul>
      <li>Expliquez le contournement par injection.</li>
      <li>Appliquez les correctifs (requêtes préparées, validation, séparation code/données).</li>
    </ul>
    <p><a href="./logout.php">Se déconnecter</a></p>
  </div>
  <p><a href="./">← Accueil</a></p>
</body>
</html>
