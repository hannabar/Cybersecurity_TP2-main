<?php require_once __DIR__.'/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Connexion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style> body{font-family:system-ui,sans-serif;margin:2rem;} label{display:block;margin:.5rem 0 .25rem;} input{padding:.5rem;width:280px;} button{padding:.5rem 1rem;margin-top:.75rem;} pre{background:#f4f4f4;padding:.5rem;border-radius:6px;} .err{color:#b00;} </style>
</head>
<body>
  <h2>Connexion </h2>
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = $_POST['username'] ?? '';
      $password = $_POST['password'] ?? '';

      $sql = "SELECT id, username, role FROM users WHERE username = '$username' AND password = '$password'";

      try {
          $res = db()->query($sql)->fetch();
          if ($res) {
              $_SESSION['user'] = $res;
              echo "<p><strong>Connexion réussie :</strong> " . htmlspecialchars($res['username']) . "</p>";
              echo "<p><a href='./admin.php'>Aller sur Admin →</a></p>";
          } else {
              echo "<p class='err'>Identifiants invalides.</p>";
          }
      } catch (Throwable $e) {
          echo "<p class='err'>Erreur SQL : " . htmlspecialchars($e->getMessage()) . "</p>";
      }
  }
  ?>
  <form method="post">
    <label for="username">Nom d'utilisateur</label>
    <input id="username" name="username" required />
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="text" required />
</br>
    <button type="submit">Se connecter</button>
  </form>
  
</body>
</html>
