# Dockeriser et déployer l’application Symfony Garage

## 1. Architecture

- `nginx` : reçoit les requêtes HTTP et sert `public/` ;
- `php` : exécute Symfony avec PHP-FPM ;
- `db` : conserve MariaDB dans un volume persistant.

MariaDB ne publie aucun port. En production, le Nginx Docker est uniquement joignable depuis le VPS sur `127.0.0.1:8080`.

## 2. Installer les fichiers dans le projet

Copier dans la racine Symfony :

```text
docker/
compose.yaml
compose.prod.yaml
.dockerignore
.env.docker.example
.env.prod.local.example
```

La racine correcte est celle qui contient déjà `composer.json`, `bin/console`, `src/`, `config/` et `public/`.

## 3. Développement local

Créer l’environnement :

```bash
cp .env.docker.example .env.docker
```

Construire et démarrer :

```bash
docker compose build
docker compose up -d
docker compose exec php composer install
docker compose exec php php bin/console doctrine:database:create --if-not-exists
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec php php bin/console cache:clear
```

Ouvrir : `http://localhost:8080`.

Commandes utiles :

```bash
docker compose ps
docker compose logs -f
docker compose logs -f php
docker compose exec php php bin/console about
docker compose exec php php bin/console doctrine:schema:validate
docker compose down
```

Ne pas exécuter `docker compose down -v` sauf si la suppression totale de la base locale est volontaire.

## 4. Tester la construction de production localement

```bash
cp .env.prod.local.example .env.prod.local
```

Modifier tous les secrets, puis :

```bash
docker compose -f compose.prod.yaml build
docker compose -f compose.prod.yaml up -d
docker compose -f compose.prod.yaml exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose -f compose.prod.yaml exec php php bin/console cache:clear --env=prod
```

## 5. Préparer le VPS Ubuntu

Pointer d’abord le domaine vers l’adresse IPv4 du VPS avec un enregistrement DNS `A`.

Connexion :

```bash
ssh utilisateur@IP_DU_VPS
```

Installer les prérequis :

```bash
sudo apt update
sudo apt upgrade -y
sudo apt install -y ca-certificates curl git nginx certbot python3-certbot-nginx
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo $VERSION_CODENAME) stable" | sudo tee /etc/apt/sources.list.d/docker.list >/dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker "$USER"
```

Se déconnecter puis se reconnecter afin que le groupe Docker soit appliqué.

Pare-feu :

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
sudo ufw status
```

## 6. Copier le projet sur le VPS

Méthode Git recommandée :

```bash
sudo mkdir -p /opt/garage
sudo chown "$USER":"$USER" /opt/garage
git clone URL_DU_DEPOT_GIT /opt/garage
cd /opt/garage
```

Le dépôt ne doit contenir ni `.env.prod.local`, ni mots de passe, ni sauvegardes SQL.

## 7. Créer les secrets de production

```bash
cd /opt/garage
cp .env.prod.local.example .env.prod.local
chmod 600 .env.prod.local
openssl rand -hex 32
openssl rand -base64 36
```

Reporter les valeurs générées dans `.env.prod.local`. Si le mot de passe de base contient `@`, `:`, `/`, `?`, `#` ou `%`, encoder ce mot de passe dans `DATABASE_URL` :

```bash
python3 -c "import urllib.parse; print(urllib.parse.quote(input('Mot de passe : '), safe=''))"
```

`DB_PASSWORD` reçoit le mot de passe normal ; seule la partie mot de passe de `DATABASE_URL` reçoit la version encodée.

## 8. Démarrer en production

```bash
cd /opt/garage
docker compose -f compose.prod.yaml build --pull
docker compose -f compose.prod.yaml up -d
docker compose -f compose.prod.yaml ps
docker compose -f compose.prod.yaml exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose -f compose.prod.yaml exec php php bin/console cache:clear --env=prod
docker compose -f compose.prod.yaml exec php php bin/console doctrine:schema:validate
curl -I http://127.0.0.1:8080
```

## 9. Configurer le domaine et HTTPS

Copier `vps-nginx.conf.example` et remplacer `garage.example.com` :

```bash
sudo cp vps-nginx.conf.example /etc/nginx/sites-available/garage
sudo nano /etc/nginx/sites-available/garage
sudo ln -s /etc/nginx/sites-available/garage /etc/nginx/sites-enabled/garage
sudo nginx -t
sudo systemctl reload nginx
```

Créer le certificat :

```bash
sudo certbot --nginx -d garage.example.com
sudo certbot renew --dry-run
```

## 10. Déploiements suivants

```bash
cd /opt/garage
git pull --ff-only
docker compose -f compose.prod.yaml build --pull
docker compose -f compose.prod.yaml up -d --remove-orphans
docker compose -f compose.prod.yaml exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose -f compose.prod.yaml exec php php bin/console cache:clear --env=prod
docker image prune -f
```

Toujours sauvegarder la base avant une migration importante.

## 11. Sauvegarder et restaurer MariaDB

Créer le dossier :

```bash
sudo mkdir -p /opt/backups/garage
sudo chown "$USER":"$USER" /opt/backups/garage
```

Sauvegarde :

```bash
cd /opt/garage
set -a
. ./.env.prod.local
set +a
docker compose -f compose.prod.yaml exec -T db mariadb-dump -u root -p"$DB_ROOT_PASSWORD" --single-transaction --routines --triggers "$DB_NAME" | gzip > "/opt/backups/garage/garage-$(date +%F-%H%M).sql.gz"
```

Restauration, opération destructive pour la base cible :

```bash
gunzip -c /opt/backups/garage/SAUVEGARDE.sql.gz | docker compose -f compose.prod.yaml exec -T db mariadb -u root -p"$DB_ROOT_PASSWORD" "$DB_NAME"
```

## 12. Diagnostic

```bash
docker compose -f compose.prod.yaml ps
docker compose -f compose.prod.yaml logs --tail=200 nginx
docker compose -f compose.prod.yaml logs --tail=200 php
docker compose -f compose.prod.yaml logs --tail=200 db
docker compose -f compose.prod.yaml exec php php bin/console about
docker compose -f compose.prod.yaml exec php php bin/console debug:router
```

Une erreur `Connection refused` vers MariaDB indique généralement que `DATABASE_URL` n’utilise pas le nom d’hôte `db`. Une erreur Nginx `502 Bad Gateway` indique généralement que PHP-FPM n’est pas démarré ou que Nginx ne peut pas joindre `php:9000`.
