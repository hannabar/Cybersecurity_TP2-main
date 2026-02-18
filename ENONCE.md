# Énoncé — TP Sécurité Web (MySQL)



### Mise en route
- Importer `tp_security.sql` (phpMyAdmin).
- Configurer `config.php` si nécessaire.
- `php -S 127.0.0.1:8000 -t .`

### Exercice 1 —  (≈40 min)
- Test : `alice / alice123`
- Payload : `' OR '1'='1` ou `' OR '1'='1' --` 
- Expliquer pourquoi la concaténation rend la requête injectable.
- Proposer la correction (requêtes préparées).

### Exercice 2 — XSS stockée (≈30 min)
- Poster : `<script>alert('XSS');</script>`
- Constater l'exécution au rechargement.
- Corriger (`htmlspecialchars`, whitelist, éventuellement CSP).

### Exercice 3 — Auth sécurisée (≈20–30 min)
- faire `login_secure.php` : usage de `password_verify` et paramétrage.
- Comparer à la version vulnérable et justifier l’échec de l’injection.

### Rendu (≈20–30 min)
- Mini-rapport (1 page) : vulnérabilités, exploitation (captures), correctifs appliqués.
