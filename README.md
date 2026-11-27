# Mini Project & Task Manager

A simple project and task management web app built with Laravel, Breeze, and Tailwind CSS.

## Getting Started

### 1. Install dependencies
```bash
composer install
npm install
npm run build
```

### 2. Environment configuration
```bash
cp .env.example .env
php artisan key:generate
```
Update the `DB_*` variables in `.env` with your PostgreSQL credentials.

### 3. Database setup & seed
```bash
php artisan migrate --seed
```

### 4. Run the development server
```bash
php artisan serve
```

Default login credentials:
- **Email:** `test@example.com`
- **Password:** `password`

## Running Tests
```bash
php artisan test
```

