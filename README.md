# IHF - Permit System (EPTW)

Built using Laravel, Livewire, Alpine, Bootstrap, Inertia, TypeScript & VueJS.

The application requires PHP 8.5.

## Installation [Development]

Run: `composer update --no-scripts` and `npm install` to prepare Laravel and front-end assets

Copy .env.example to .env and enter correct database credentials in this new file

Run `php artisan migrate:fresh --seed` to load and seed database

Run `npm run serve` to load development view and compile CSS and JS resources

## Testing

`php artisan test --compact` for Pest

`composer phpstan` for Larastan

`npx repomix --include "app/**,routes/**,config/**,database/seeders/**,*.tf"` for STRIDE threat model analysis

## Notes

CLAUDE.md has various built-in and custom AI guidelines
