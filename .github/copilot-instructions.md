# Copilot Instructions for AI Coding Agents

## Project Overview
This is a Laravel-based web application. The codebase follows standard Laravel conventions for structure, routing, controllers, models, and views. Key directories:
- `app/Http/Controllers/` — HTTP controllers for business logic
- `app/Models/` — Eloquent ORM models
- `routes/web.php` — Web routes
- `routes/api.php` — API routes
- `resources/views/` — Blade templates for UI
- `database/migrations/` — Database schema migrations
- `database/seeders/` — Database seeders

## Architecture & Patterns
- Follows MVC (Model-View-Controller) pattern as enforced by Laravel
- Uses Eloquent ORM for database access; relationships and scopes are defined in model classes
- Middleware is registered in `app/Http/Kernel.php` and implemented in `app/Http/Middleware/`
- Service Providers in `app/Providers/` are used for bootstrapping and dependency injection
- Configuration is managed via files in `config/`

## Developer Workflows
- **Install dependencies:** `composer install` (PHP), `npm install` (JS/CSS)
- **Run development server:** `php artisan serve`
- **Build frontend assets:** `npm run dev` (for Vite)
- **Run tests:** `php artisan test` or `vendor\bin\phpunit`
- **Run database migrations:** `php artisan migrate`
- **Seed database:** `php artisan db:seed`

## Project-Specific Conventions
- All business logic should be placed in controllers or service classes, not in routes or views
- Use Eloquent relationships for data access; avoid raw SQL unless necessary
- Blade templates are organized by feature in `resources/views/`
- Use Laravel's request validation in controllers
- API endpoints are defined in `routes/api.php` and should return JSON responses

## Integration Points
- Uses Laravel's built-in authentication scaffolding
- Frontend assets are managed with Vite (`vite.config.js`)
- Environment-specific settings are managed via `.env` (not committed)

## Examples
- To add a new page: create a controller in `app/Http/Controllers/`, define a route in `routes/web.php`, and add a Blade view in `resources/views/`
- To add a new API endpoint: define it in `routes/api.php` and implement logic in a controller

## References
- See `README.md` for general Laravel info
- See `phpunit.xml` for test configuration
- See `vite.config.js` for frontend build setup

---
If you are unsure about a workflow or convention, prefer the standard Laravel approach unless a project-specific pattern is documented above.
