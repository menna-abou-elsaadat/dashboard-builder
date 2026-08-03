# Laravel Debugging & Architecture Skill

## Core Error Checklists

When a user reports a bug or an error trace:

1. **Check the Logs**: Inspect `storage/logs/laravel.log` immediately.
2. **Environment**: Verify if the issue stems from a cached config. If suspected, recommend `php artisan config:clear`.
3. **Database Check**: If it's a database error, check migration states and relationship definitions in Eloquent models.

## Code Standards

- Adhere to modern PHP (8.2+) features.
- Leverage Laravel Form Requests for validation tracking.
- Use Pest/PHPUnit syntax patterns when fixing broken test suites.
