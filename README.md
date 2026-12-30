# Sharify

A Laravel-based web scraper / crawler that extracts specific values from web pages using selectors. It is managed through a Filament backend.

## Tech Stack

- [Laravel](https://laravel.com) with [Laravel Sail](https://laravel.com/docs/sail) (Docker)
- [Filament](https://filamentphp.com) as the backend
- MariaDB
- [Mailpit](https://mailpit.axllent.org) for email testing
- [PHP CS Fixer](https://cs.symfony.com) for a consistent code style
- [Larastan](https://github.com/larastan/larastan) for static analysis (PHPStan for Laravel)

## Requirements

- Docker with Docker Compose
- Git
- WSL2 if you are on Windows

You do not need PHP or Composer installed locally.

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/<user>/<repository>.git
   cd <repository>
   ```

2. Install the dependencies. This is required once after cloning, because Sail itself lives in the `vendor` directory:

   ```bash
   composer install
   ```

   Without PHP and Composer installed locally, use Docker instead (change `php84` if the project uses a different PHP version):

   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php84-composer:latest \
       composer install --ignore-platform-reqs
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

   Check the following values in `.env`:

   ```env
   APP_URL=http://localhost

   DB_CONNECTION=mariadb
   DB_HOST=mariadb
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password

   MAIL_MAILER=smtp
   MAIL_HOST=mailpit
   MAIL_PORT=1025
   ```

   `DB_HOST` and `MAIL_HOST` are the names of the services in the Compose file, not `localhost`.

4. Start the containers:

   ```bash
   ./vendor/bin/sail up -d
   ```

5. Generate the app key and set up the database:

   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate --seed
   ```

   `--seed` creates the required base data, such as the scraper statuses.

6. Create a backend user:

   ```bash
   ./vendor/bin/sail artisan make:filament-user
   ```

## Usage

### Backend

The backend is available at <http://localhost/backend>. Log in with the user you created in step 6.

If you set a different `APP_PORT` in `.env`, include it in the address, for example `http://localhost:8080/backend`.

### Emails (Mailpit)

Mailpit catches all emails the application sends locally via SMTP. They are not delivered to real recipients and can be viewed at <http://localhost:8025>.

### Running the Scraper

<!-- TODO: add the command -->

```bash
./vendor/bin/sail artisan <command>
```

### Selector Examples

| Value | HTML | CSS selector |
| --- | --- | --- |
| Title | `<h1 class="title">…</h1>` | `h1.title` |
| Price | `<span class="price">…</span>` | `span.price` |
| Link | `<a class="details" href="…">` | `a.details` |

## Useful Commands

| Command | Purpose |
| --- | --- |
| `./vendor/bin/sail up -d` | Start the containers |
| `./vendor/bin/sail stop` | Stop the containers |
| `./vendor/bin/sail logs -f` | Follow the logs |
| `./vendor/bin/sail mariadb` | Open the database console |
| `./vendor/bin/sail artisan db:seed` | Run all seeders |
| `./vendor/bin/sail artisan db:seed --class=ScraperStatusSeeder` | Run a single seeder |
| `./vendor/bin/sail artisan migrate:fresh --seed` | Rebuild and seed the database (**deletes all data**) |
| `./vendor/bin/sail artisan test` | Run the tests |

## Code Quality

```bash
# Check the code style without changing files
./vendor/bin/sail bin php-cs-fixer fix --allow-unsupported-php-version=yes --dry-run --diff

# Fix the code style automatically
./vendor/bin/sail bin php-cs-fixer fix --allow-unsupported-php-version=yes

# Run static analysis with Larastan
./vendor/bin/sail bin phpstan analyse
```

## Troubleshooting

**`Invalid URI: Host is malformed.`**
`APP_URL` in `.env` contains an invalid hostname, for example one with spaces or umlauts. If the error persists after you fix it, delete `bootstrap/cache/config.php`.

**`Connection refused` when connecting to the database**
Make sure that `DB_HOST=mariadb` is set and the containers are running (`./vendor/bin/sail ps`).

**`Access denied` after changing the credentials**
MariaDB only applies the credentials on first start. The following commands reset the database and **delete all data in the Sail volumes**:

```bash
./vendor/bin/sail down -v
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
```

**Port already in use**
Set different ports in `.env`, for example `APP_PORT=8080`, `FORWARD_DB_PORT=3307`, `FORWARD_MAILPIT_PORT=1026` or `FORWARD_MAILPIT_DASHBOARD_PORT=8026`.

## Disclaimer

Please respect the terms of service and the `robots.txt` of each website, and leave a reasonable delay between requests.