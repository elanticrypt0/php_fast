# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a FlightPHP v3 microframework application using Docker for containerization with Apache, PHP 8.3, and MySQL 5.7.

## Docker Commands

### Start the application
```bash
docker-compose up -d
# or
docker compose up -d
```

### Access the application
http://localhost:8081 (configured via APP_PORT in .env)

### Stop containers
```bash
docker-compose down
```

### Reset containers and rebuild
```bash
./docker_reset.sh
```

### View logs
```bash
docker logs app
docker logs mysql
```

### Access container shell
```bash
docker exec -it app bash
```

## Development Commands

### Install dependencies
```bash
composer install
```

### Start built-in PHP server (without Docker)
```bash
composer start
# Runs on http://localhost:8000
```

### Run CLI commands via Runway
```bash
php runway [command]
```

## Architecture

### Entry Point Flow
1. `public/index.php` - Web entry point (all HTTP requests route here)
2. `app/config/bootstrap.php` - Bootstraps the application, loads config, services, and routes
3. `app/config/config.php` - Configuration file (copy from config_sample.php)
4. `app/config/services.php` - Service registration and dependency injection
5. `app/config/routes.php` - Route definitions

### Directory Structure
- `app/controllers/` - Route controllers (namespace: `app\controllers`)
- `app/middlewares/` - Custom middleware classes
- `app/models/` - Data models (typically using flightphp/active-record)
- `app/views/` - View templates
- `app/commands/` - Custom CLI commands for Runway (built on adhocore/cli)
- `app/utils/` - Utility/helper functions
- `app/logic/` - Business logic classes (for large projects)
- `public/` - Web root (only this directory should be exposed to web server)

### Key Files
- `.runway-config.json` - Runway CLI configuration
- `.env` - Docker environment variables (not used by PHP app)
- `app/config/config.php` - PHP application configuration (not .env based)

## Coding Standards

### Namespaces
Use lowercase namespaces. Example: `namespace app\controllers;`

### Routes
Define routes in `app/config/routes.php` using:
- `$router->get()` for GET requests
- `$router->post()` for POST requests
- `$router->map()` for all HTTP methods
- Best practice: `[ MyController::class, 'myMethod' ]` for controller references

### Controllers
- Inject `Engine $app` by default unless custom DI is configured
- Keep controllers focused; move complex business logic to `app/logic/` for large projects

### Configuration
- Do NOT use .env files for PHP configuration
- All config in `app/config/config.php` (copy from `config_sample.php` to start)
- Access config via `$config` variable in bootstrap, services, and routes files

### Security Requirements
- Always use prepared statements for database queries (never concatenate user input)
- Always escape output in views to prevent XSS
- Hash passwords with `password_hash()` and verify with `password_verify()`
- Sanitize and validate all user input
- Set appropriate CORS headers via middleware
- Never display sensitive errors in production

### CLI Commands
- Place custom commands in `app/commands/`
- Built using adhocore/cli (NOT Symfony Console)
- Runway automatically discovers commands in this directory

## Database Connection

Configure database in `app/config/config.php` and `app/config/services.php`. Docker MySQL service:
- Host: `db` (service name in docker-compose)
- Port: 3306
- Database: configured in .env (FLIGHT_DB)
- User/Password: configured in .env (FLIGHT_USER/FLIGHT_PASSWORD)

## Installed Packages

Core packages:
- `flightphp/core` - FlightPHP v3 framework
- `flightphp/runway` - CLI tool (built on adhocore/cli)
- `tracy/tracy` - Error handler and debugger
- `flightphp/tracy-extensions` - Flight-specific Tracy debug panels

## Conventions

- Use PSR-1 coding standards
- Use strict comparisons (`===`)
- Favor simplicity over abstraction
- Only add dependencies when necessary
- Document root is `public/` directory
