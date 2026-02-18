<?php require_once __DIR__.'/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>TP Sécurité Web — MySQL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body{font-family:system-ui,sans-serif;margin:2rem;}
    nav a{margin-right:1rem;}
    code{background:#f4f4f4;padding:.1rem .3rem;border-radius:4px;}
    .badge{display:inline-block;padding:.15rem .5rem;background:#eee;border-radius:999px;margin-left:.5rem;}
  </style>
</head>
<body>
  <h1>TP Sécurité Web — Base MySQL</h1>
  <nav>
    <a href="./login.php">Login</a>
    <a href="./admin.php">Admin</a>
    <a href="./comment.php">Commentaires</a>
  </nav>
  <hr/>
  <p>
    Utilisateur courant :
    <?php if (current_user()): ?>
      <strong><?= htmlspecialchars(current_user()['username']) ?></strong>
      <span class="badge"><?= htmlspecialchars(current_user()['role']) ?></span>
      — <a href="./logout.php">Se déconnecter</a>
    <?php else: ?>
      <em>non connecté</em>
    <?php endif; ?>
  </p>
  
</body>
</html>
