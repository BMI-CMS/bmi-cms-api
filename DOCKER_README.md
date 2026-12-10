# Docker Setup — Laptop & AWS

The same files run on both the laptop and AWS. Only `.env` is different.

## Files to add to your Laravel project (root folder)

```
your-project/
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── .gitattributes
├── .env.docker.example
└── docker/
    ├── entrypoint.sh
    ├── nginx/default.conf
    └── php/custom.ini
```

What runs:

| Service | What it is | Exposed |
|---|---|---|
| `web`   | Nginx | `APP_PORT` (8080 laptop / 80 AWS) |
| `app`   | Laravel on PHP 8.3-FPM | internal only |
| `queue` | `php artisan queue:work` | internal only |
| `db`    | MySQL 8.0 | `127.0.0.1:3307` (this machine only) |

> Make sure `composer.lock` and `package-lock.json` are committed. The build uses them.

---

## Part 1 — Laptop

**Requirement:** Docker Desktop installed and running.

```bash
# 1. Create your .env from the docker template
cp .env.docker.example .env
#    -> copy over any custom keys from your old .env
#    -> set DB_DATABASE / DB_USERNAME / DB_PASSWORD / DB_ROOT_PASSWORD

# 2. Build the images
docker compose build

# 3. Generate an app key and paste it into .env as APP_KEY=base64:...
docker compose run --rm --no-deps app php artisan key:generate --show

# 4. Start everything (migrations run automatically)
docker compose up -d

# 5. Seed the database (first time only)
docker compose exec -u www-data app php artisan db:seed --force
```

Open **http://localhost:8080**

To connect a DB tool (TablePlus, DBeaver, Workbench), use host `127.0.0.1`, port `3307`, and the user and password from `.env`.

### After changing code on your laptop

The code is built into the image, so rebuild after you change it:

```bash
docker compose up -d --build
```

---

## Part 2 — AWS (EC2)

### One-time server setup

1. **Launch an EC2 instance:** Ubuntu 24.04, **t3.small or larger** (MySQL and the image build need about 2 GB RAM).
2. **Security group inbound rules:**
   - SSH `22`: your IP only
   - HTTP `80`: anywhere (or only your testers' IPs)
   - Do **not** open 3306/3307
3. **SSH in and install Docker:**
   ```bash
   curl -fsSL https://get.docker.com | sudo sh
   sudo usermod -aG docker $USER
   exit   # log out and SSH back in
   ```
4. **Clone the repo.** If it's private, use a GitHub deploy key or a personal access token.
   ```bash
   git clone <your-repo-url> app
   cd app
   ```
5. **Create `.env` for AWS:**
   ```bash
   cp .env.docker.example .env
   nano .env
   ```
   Change these values:
   ```
   APP_ENV=staging
   APP_DEBUG=false
   APP_URL=http://<EC2-PUBLIC-IP>
   APP_PORT=80
   DB_PASSWORD=<strong password>
   DB_ROOT_PASSWORD=<strong password>
   ```
6. **Build, add the key, start, and seed** (same as on your laptop):
   ```bash
   docker compose build
   docker compose run --rm --no-deps app php artisan key:generate --show   # paste into .env
   docker compose up -d
   docker compose exec -u www-data app php artisan db:seed --force
   ```

Testers open **http://<EC2-PUBLIC-IP>**

> Tip: give the instance an **Elastic IP** so the address doesn't change when the instance restarts.

### Applying new changes (every update)

```bash
cd ~/app
git pull
docker compose up -d --build
```

Migrations run automatically when the app container starts. The database and uploaded files are kept in Docker volumes, so they survive rebuilds.

---

## Handy commands

```bash
docker compose ps                                      # status
docker compose logs -f app                             # Laravel/PHP logs
docker compose logs -f web                             # Nginx logs
docker compose exec -u www-data app php artisan tinker
docker compose exec -u www-data app php artisan migrate:fresh --seed --force   # WIPES DB
docker compose exec -u www-data app tail -f storage/logs/laravel.log
docker compose restart app queue                       # after editing .env
docker compose down                                    # stop (data kept)
docker compose down -v                                 # stop AND delete DB + storage
docker image prune -f                                  # free disk after many rebuilds
```

Always add `-u www-data` when running artisan with `exec`. That way the log and cache files stay writable by the app.

## Notes

- **`.env` is never committed.** Create it separately on each machine.
- After editing `.env`, run `docker compose restart app queue` (or `up -d`). Config is re-cached on start.
- If you don't use queues, remove the `queue` service from `docker-compose.yml`.
- If you use the scheduler (`schedule:run`), ask me and I'll add a scheduler service.
- If you use Redis, ask me and I'll add a Redis service.
- Windows: `.gitattributes` keeps `entrypoint.sh` with LF line endings. Commit it **before** cloning on AWS.
