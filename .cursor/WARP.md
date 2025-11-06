# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

## Development Commands

### Build & Development
```bash
# Start development server (includes Laravel server, queue worker, and Vite)
composer run dev

# Start with SSR support
composer run dev:ssr

# Build frontend assets
npm run build

# Build with SSR
npm run build:ssr

# Start only frontend development
npm run dev
```

### Testing
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ExampleTest.php

# Filter tests by name
php artisan test --filter=testName

# Run with coverage
composer run test
```

### Code Quality
```bash
# Fix code formatting (run before finalizing changes)
vendor/bin/pint --dirty

# Check TypeScript types
npm run types

# Lint and fix JavaScript/TypeScript
npm run lint

# Format JavaScript/TypeScript
npm run format

# Check formatting only
npm run format:check
```

### Laravel Boost Tools
```bash
# List available artisan commands with parameters
list-artisan-commands

# Generate absolute project URLs
get-absolute-url

# Execute PHP code and query models
tinker

# Read from database
database-query

# Read recent browser logs
browser-logs

# Search Laravel ecosystem documentation
search-docs
```

## Architecture Overview

### Technology Stack
- **PHP 8.4.11** with **Laravel 12** (streamlined structure)
- **Filament v3** - Admin panel with TALL stack
- **Livewire v3** + **Volt v1** - Full-stack framework with single-file components
- **React 19** + **Inertia.js v2** - Modern frontend with SSR support
- **Flux UI Free v2** - Component library built with Tailwind CSS
- **Tailwind CSS v4** - Utility-first styling with dark mode
- **Pest v4** - Testing framework with browser testing support

### Application Structure

**Backend (Laravel 12):**
- `app/` - Core application logic organized by domain
  - `Enums/` - Type-safe enumerations (e.g., UserRole)
  - `Filament/` - Admin panel resources and components
  - `Http/` - Controllers and middleware
  - `Livewire/` - Traditional Livewire components
  - `Models/` - Eloquent models with relationships
  - `Services/` - Business logic services
  - `Traits/` - Reusable traits (GlobalActions for Filament resources)
- `bootstrap/app.php` - Application bootstrap (middleware, exceptions, routing)
- `bootstrap/providers.php` - Service provider registration
- `routes/` - Route definitions (web.php, auth.php, console.php)

**Frontend (Dual Approach):**
1. **Inertia.js + React Pages** (`resources/js/pages/`)
   - Full React pages with SSR support
   - Client-side: `resources/js/app.tsx`
   - Server-side: `resources/js/ssr.tsx`
   - Layouts in `resources/js/layouts/`

2. **Livewire + Volt Components** (`resources/views/livewire/`)
   - Single-file PHP/Blade components
   - Real-time interactivity without JavaScript

**View Organization:**
- `resources/views/components/` - Blade components
  - `layouts/` - Main application layouts
  - `partials/` - Reusable sections (header, footer)
  - `ui/` - General UI components
  - `filament/` - Filament-specific components
- `resources/views/flux/` - Flux UI components
- `resources/views/pages/` - Main application pages

### Authorization System
- **Role-based access control** using `UserRole` enum
- **HasRoles trait** for user role management with automatic caching
- Methods: `hasRole()`, `hasAnyRole()`, `hasAllRoles()`, `assignRole()`, `syncRoles()`
- Cache key: `user.{id}.roles` (auto-cleared on role updates)

### Key Architectural Patterns
- **GlobalActions trait** - Standardized Filament resource actions
- **Translation system** - Laravel localization (Arabic primary, English secondary)
- **Streamlined Laravel 12 structure** - No `app/Http/Middleware/`, commands auto-register
- **Type safety** - Strict typing with PHP 8 features and enums

## Development Conventions

### PHP Standards
- Always use curly braces for control structures
- PHP 8 constructor property promotion required
- Explicit return type declarations mandatory
- Use `casts()` method over `$casts` property (Laravel 12 convention)
- PHPDoc blocks preferred over inline comments

### Database & Models
- Use Eloquent relationships over raw queries
- Implement proper eager loading to prevent N+1 problems
- Short migration names: `000_users.php`
- Include all column attributes when modifying migrations
- Create factories and seeders for new models

### Frontend Guidelines
- **Tailwind CSS v4**: Use `@import "tailwindcss";` (not `@tailwind` directives)
- **Gap utilities** for spacing instead of margins
- **Dark mode support** with `dark:` prefixes
- **RTL support** using logical CSS properties (start/end)

### Testing Strategy
- **Pest v4** for all tests with browser testing capabilities
- Test location: `tests/Feature/` and `tests/Unit/`
- Livewire tests: Use `Livewire::test()` or `Volt::test()`
- Browser tests: `tests/Browser/` directory
- Use specific assertions (`assertForbidden` not `assertStatus(403)`)

### Localization Requirements
- Arabic primary, English secondary
- All text must be translated in both languages
- Never hardcode text in views
- File structure: `app.php` for common, module-specific files for unique translations
- Run `php artisan locale:check` to find missing translations

## Laravel Herd Integration
- Application served at `https://my-app.test` (always available)
- No need to run server commands - automatically served via Herd
- Use `get-absolute-url` tool for generating correct project URLs

## Important Notes
- **Laravel Boost MCP server** provides powerful debugging and documentation tools
- **Never commit changes** unless explicitly requested by user
- **Search documentation** using `search-docs` before making code changes
- **Run linting commands** before finalizing changes
- **Use existing components** before creating new ones
- **Follow existing conventions** by checking sibling files