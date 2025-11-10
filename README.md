# My Laravel Application

This project is a Laravel application built with a modern stack, focusing on robust backend features, a dynamic frontend, and efficient development practices. It adheres to specific guidelines and leverages powerful tools to streamline development.

## Table of Contents
- [Features](#features)
- [Installation](#installation)
- [Usage](#usage)
- [Testing](#testing)
- [Code Formatting](#code-formatting)
- [Application Structure & Architecture](#application-structure--architecture)
- [Database](#database)
- [Filament](#filament)
- [Livewire & Volt](#livewire--volt)
- [Tailwind CSS](#tailwind-css)
- [Laravel Herd](#laravel-herd)
- [Laravel Boost (MCP Server)](#laravel-boost-mcp-server)
- [PHP Conventions](#php-conventions)
- [Security](#security)
- [Workflow](#workflow)

## Features

This application leverages the following key technologies and practices:

-   **PHP**: Version 8.4.11
-   **Laravel Framework**: Version 12 (streamlined file structure)
-   **Filament**: v3 - A TALL stack admin panel for Laravel, used for building CRUD interfaces and administrative dashboards.
-   **Livewire**: v3 - A full-stack framework for Laravel that makes building dynamic interfaces simple, without leaving the comfort of PHP.
-   **Livewire Volt**: v1 - A functional API for Livewire that supports single-file components, allowing PHP logic and Blade templates to co-exist.
-   **Flux UI Free**: v2 - A component library for Livewire, built with Tailwind CSS, providing a set of reusable UI components.
-   **Tailwind CSS**: v4 - A utility-first CSS framework for rapidly building custom designs, including dark mode support.
-   **Pest PHP**: v4 - An elegant PHP testing framework with a focus on simplicity, supporting unit, feature, and browser testing.
-   **Laravel Pint**: v1 - An opinionated PHP code style fixer for Laravel.
-   **Authorization System**: Role-based access control using `UserRole` enum and `HasRoles` trait, with cached roles.
-   **Translation**: Laravel's built-in translation system with language files (`lang/en`, `lang/ar`) and helper functions (`localized()`, `switchLangPath()`).
-   **Global Actions Trait**: `App\Traits\GlobalActions` provides common actions for Filament resources (header actions, filters, table columns, form actions, table actions, table bulk actions, and `scopeActive`).
-   **Laravel Herd**: Used for serving the application locally.
-   **Laravel Boost**: An MCP server providing powerful tools for development, debugging, and documentation search.

## Installation

To get this project up and running, follow these steps:

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/Mahmoud-Matouk/ai-automation
    cd ai-automation
    ```

2.  **Install PHP Dependencies:**
    ```bash
    composer install
    ```

3.  **Install JavaScript Dependencies:**
    ```bash
    npm install -g yarn
    npm install --save-dev vite
    npm audit fix --force
    npm run build
    ```

4.  **Environment Configuration:**
    Copy the example environment file and generate an application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Edit the `.env` file to configure your database and other settings.

5.  **Database Migration and Seeding:**
    Run the database migrations and seeders to set up your database:
    ```bash
    php artisan migrate:fresh --seed
    ```

## Usage

The application is served by Laravel Herd and will be available at `https://ai-automation.test` (or similar, depending on your Herd configuration). You must not run any commands to make the site available via HTTP(s); it is *always* available through Laravel Herd.

To start the development server for frontend assets:
```bash
npm run dev
```
If frontend changes are not reflected, you might need to run `npm run build` or `composer run dev`.

## Testing

This project uses Pest for testing, supporting Unit, Feature, and Browser tests.

-   **Run all tests:**
    ```bash
    php artisan test
    ```
-   **Run tests in a specific file:**
    ```bash
    php artisan test tests/Feature/ExampleTest.php
    ```
-   **Filter tests by name:**
    ```bash
    php artisan test --filter=testName
    ```
-   **Browser Tests**: Live in `tests/Browser/`. They can use Laravel features like `Event::fake()`, `assertAuthenticated()`, and model factories.
-   **Assertions**: Use specific assertion methods like `assertForbidden` instead of generic `assertStatus(403)`.
-   **Mocking**: Use `Pest\Laravel\mock` or `$this->mock()` for mocking.
-   **Datasets**: Utilize datasets to simplify tests with duplicated data, especially for validation rules.

## Code Formatting

This project uses Laravel Pint for code formatting. To fix any formatting issues, run:
```bash
vendor/bin/pint --dirty
```

## Application Structure & Architecture

-   Follows Laravel and Livewire best practices.
-   Maintains clean, modular, and consistent code organization.
-   Uses type hints and strict typing.
-   Adheres to DRY (Don't Repeat Yourself) principles.
-   Middleware files are not in `app/Http/Middleware/` (Laravel 12 streamlined structure).
-   `bootstrap/app.php` is used to register middleware, exceptions, and routing files.
-   `bootstrap/providers.php` contains application-specific service providers.
-   Console commands in `app/Console/Commands/` are auto-registered.
-   Do not create new base folders or change application dependencies without approval.
-   Check for existing components to reuse before writing new ones.

## Database

-   Uses Eloquent models and relationships, preferring them over raw queries.
-   Migrations use short names (e.g., `000_users.php`), combine related tables when possible, and use appropriate indexing.
-   Eloquent casts are set in a `casts()` method on models (Laravel 12 convention).
-   Eager loading is used to prevent N+1 query problems.
-   New models should have useful factories and seeders.
-   When modifying a column in a migration, include all previously defined attributes.

## Filament

Filament is a Server-Driven UI (SDUI) framework for Laravel, built on Livewire, Alpine.js, and Tailwind CSS.

-   **Artisan Commands**: Use Filament-specific Artisan commands (e.g., `php artisan make:filament-resource`) to create new files, always passing `--no-interaction` and valid arguments.
-   **Core Features**: Utilizes Actions, Forms, Infolists, Notifications, Panels, Resources, Schemas, Tables, and Widgets.
-   **Resources**: Located in `app/Filament/Resources/`, with auto-generated pages (List, Create, Edit).
-   **Forms & Tables**: Use `Forms\Components` and `Tables\Columns` namespaces, respectively, with fluent method chaining.
-   **Relationships**: Use the `relationship()` method on form components for select, checkbox, repeater, or Fieldset options.
-   **Testing**: Filament functionality is tested using `livewire()` or `Livewire::test()`, ensuring authentication. Examples for table, create resource, multiple panels, and action calls are available.
-   **Production Optimization**: Use `php artisan filament:optimize`.
-   **Access Control**: Requires implementing `FilamentUser` contract for production access control.

## Livewire & Volt

-   **Livewire Best Practices**: Components require a single root element, use `wire:loading` and `wire:dirty` for delightful loading states, and `wire:key` in loops.
-   **Lifecycle Hooks**: Prefer `mount()` and `updatedFoo()` for initialization and reactive side effects.
-   **Livewire 3 Changes**: Uses `wire:model.live` for real-time updates (default `wire:model` is deferred), `App\Livewire` namespace for components, and `$this->dispatch()` for events. Alpine.js is included with Livewire.
-   **Volt Components**: Single-file components with PHP logic and Blade templates, created using `php artisan make:volt`. Supports class-based and functional APIs.
-   **Testing**: Livewire and Volt components are tested using `Livewire::test()` or `Volt::test()`. Tests should live in `tests/Feature/Volt` if no existing directory.

## Tailwind CSS

-   **Styling**: Uses Tailwind CSS v4 utility classes for styling.
-   **Spacing**: Employs gap utilities for spacing in flex layouts, avoiding margins.
-   **Dark Mode**: Supports dark mode using `dark:` prefixes for classes.
-   **V4 Specifics**: Uses `@import "tailwindcss";` and avoids deprecated utilities (e.g., `bg-opacity-*` replaced by `bg-black/*`, `flex-shrink-*` replaced by `shrink-*`).

## Laravel Herd

The application is served by Laravel Herd and is always available via `https://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate URLs. No additional commands are needed to make the site available via HTTP(s).

## Laravel Boost (MCP Server)

Laravel Boost is an MCP server providing powerful tools for this application:

-   **Artisan**: Use `list-artisan-commands` to check available parameters for Artisan commands.
-   **URLs**: Use `get-absolute-url` to generate correct project URLs, ensuring valid scheme, domain/IP, and port.
-   **Tinker / Debugging**: Use `tinker` for executing PHP and querying Eloquent models directly. Use `database-query` when only reading from the database.
-   **Browser Logs**: Use `browser-logs` to read recent browser logs, errors, and exceptions.
-   **Documentation Search**: Critically important `search-docs` tool for version-specific documentation across Laravel ecosystem packages (Laravel, Filament, Livewire, Tailwind, Pest, etc.). Supports simple word searches, multiple words (AND logic), quoted phrases, mixed queries, and multiple queries. Use multiple, broad, simple, topic-based queries.

## PHP Conventions

-   Always use curly braces for control structures.
-   **Constructors**: Use PHP 8 constructor property promotion in `__construct()`. Do not allow empty `__construct()` methods.
-   **Type Declarations**: Always use explicit return type declarations for methods and functions, and appropriate PHP type hints for parameters.
-   **Comments**: Prefer PHPDoc blocks over inline comments. Add useful array shape type definitions for arrays in PHPDoc.
-   **Enums**: Keys in Enums should typically be TitleCase.

## Security

-   Implement role-based access control.
-   Use proper authentication and authorization.
-   Sanitize and validate all user inputs.
-   Implement proper error handling and validation.
-   Protect against common web vulnerabilities.
-   Use Laravel's built-in security features.

## Workflow

-   Use meaningful commit messages.
-   Follow Git flow or feature branch workflow.
-   Review code before merging.
-   Document complex logic and architectural decisions.
-   When testing, use `resources/views/livewire/testing/playground.blade.php` and return it to its original state after moving tested code to a component.
