<?php require_once __DIR__.'/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Commentaires</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body{font-family:system-ui,sans-serif;margin:2rem;}
    label{display:block;margin:.5rem 0 .25rem;} input,textarea{padding:.5rem;width:480px;max-width:100%;}
    button{padding:.5rem 1rem;margin-top:.5rem;}
    .comment{border:1px solid #ddd;padding:.75rem;border-radius:8px;margin:.5rem 0;}
    .muted{color:#666;font-size:.9em;}
  </style>
</head>
<body>
  <h2>Commentaires</h2>
  <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? 'anonyme';
        $message = $_POST['message'] ?? '';
        // ❌ VOLONTAIREMENT VULNÉRABLE : insertion brute
        $stmt = db()->prepare('INSERT INTO comments(name,message,created_at) VALUES (?,?,NOW())');
        $stmt->execute([$name, $message]);
        echo "<p>Commentaire ajouté.</p>";
    }
  ?>
  <form method="post">
    <label for="name">Nom</label>
    <input id="name" name="name" placeholder="Votre nom" />
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="4" placeholder="Votre message (essayez un payload)"></textarea>
    <br>
    <button type="submit">Publier</button>
  </form>
  <h3>Historique</h3>
  <?php
    $rows = db()->query('SELECT name, message, created_at FROM comments ORDER BY id DESC')->fetchAll();
    if (!$rows) { echo "<p class='muted'>Aucun commentaire.</p>"; }
    foreach ($rows as $c):
  ?>
    <div class="comment">
  <div class="muted"><?= htmlspecialchars($c['created_at']) ?> — <strong><?= htmlspecialchars($c['name']) ?></strong></div>
  <div class="content">
    <?= htmlspecialchars($c['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
  </div>
</div>
  <?php endforeach; ?>
  <p><a href="./">← Accueil</a></p>
  
</body>
</html>
