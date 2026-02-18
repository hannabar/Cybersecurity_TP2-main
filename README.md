# TP Sécurité Web — Version MySQL (PDO)

## Prérequis
- PHP 7.4+ / 8.x avec `PDO` et `pdo_mysql`
- Serveur MySQL/MariaDB
- Navigateur web

## Installation rapide
1) Importer `tp_security.sql` dans phpMyAdmin (ou `mysql < tp_security.sql`).
2) Vérifier/adapter `config.php` (hôte, base, user, mot de passe).
3) Lancer le serveur :
   ```bash
   php -S 127.0.0.1:8000 -t .
   ```
4) Ouvrir `http://127.0.0.1:8000`.

## Comptes de démo
- admin / admin123
- alice / alice123
- bob / bob123
