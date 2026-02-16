# Registration System API

## Features
- Candidate registration
- Login with Sanctum token
- Admin-only candidate listing
- Logout
- Validation using Form Requests
- Role-based access using Middleware

## Tech Stack
- Laravel 12
- MySQL
- Sanctum
- Postman for API testing

## Setup Instructions

1. Clone project
2. composer install
3. cp .env.example .env
4. Configure DB in .env
5. php artisan key:generate
6. php artisan migrate --seed
7. php artisan serve

Admin credentials:
Email: admin@test.com
Password: Admin@123
