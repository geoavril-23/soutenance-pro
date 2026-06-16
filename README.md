# SoutenancePro

Application web de gestion des soutenances académiques (étudiants, enseignants, salles, planification) — projet IT232.

Stack : Symfony 7.2, PHP 8.2+, Doctrine ORM, PostgreSQL, Bootstrap.

## Prérequis

- PHP >= 8.2 avec les extensions `ctype`, `iconv`
- Composer
- Symfony CLI (recommandé) ou un serveur web (Apache/Nginx)
- PostgreSQL (>= 13) — ou adapter `DATABASE_URL` pour MySQL/MariaDB
- Un projet Google Cloud avec OAuth2 configuré (pour la connexion Google)

## Installation

1. **Cloner le dépôt**
   ```bash
   git clone https://github.com/geoavril-23/soutenance-pro.git
   cd soutenance-pro
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Configurer les variables d'environnement**

   Copier le fichier d'exemple puis renseigner vos propres valeurs :
   ```bash
   cp .env .env.local
   ```
   Éditer `.env.local` et définir au minimum :
   ```
   APP_SECRET=une_chaine_secrete_aleatoire
   DATABASE_URL="postgresql://USER:PASSWORD@127.0.0.1:5432/soutenance?serverVersion=16&charset=utf8"
   GOOGLE_CLIENT_ID=votre_client_id_google
   GOOGLE_CLIENT_SECRET=votre_client_secret_google
   ```
   > Ne jamais committer `.env.local` ni de vrais secrets dans `.env` (il est suivi par Git, `.env.local` ne l'est pas).

4. **Créer la base de données et exécuter les migrations**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **(Optionnel) Créer un compte administrateur**
   ```bash
   php bin/console app:create-superuser
   ```

6. **(Optionnel) Réinitialiser les données de test**
   ```bash
   php bin/console app:reset-data
   ```

## Lancement du projet

Avec Symfony CLI (recommandé) :
```bash
symfony server:start
```

Ou avec le serveur PHP intégré :
```bash
php -S 127.0.0.1:8000 -t public
```

L'application est accessible sur `http://localhost:8000`.

## Commandes utiles

| Commande | Description |
|---|---|
| `composer install` | Installe les dépendances |
| `php bin/console doctrine:migrations:migrate` | Applique les migrations en base |
| `php bin/console doctrine:migrations:diff` | Génère une nouvelle migration après modif des entités |
| `php bin/console cache:clear` | Vide le cache Symfony |
| `php bin/console app:create-superuser` | Crée un compte administrateur |
| `php bin/console app:reset-data` | Réinitialise les données |
| `symfony server:start` | Démarre le serveur de développement |
| `php bin/phpunit` | Lance les tests |

## Documentation

- [documentation.html](documentation.html) — documentation technique
- [guide_utilisateur.html](guide_utilisateur.html) — guide utilisateur (connexion, gestion étudiants/enseignants/salles/soutenances, tableaux de bord)
