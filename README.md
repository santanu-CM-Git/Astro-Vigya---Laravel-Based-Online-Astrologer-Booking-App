# Astro Vigya

Astro Vigya is a comprehensive astrology platform built with Laravel, providing online consultation services, puja bookings, and an e-commerce store for astrology-related products.

## Overview

This application enables users to connect with astrologers for consultations, book online puja services, and purchase products from an integrated store. The platform includes features for astrologer management, user management, payment processing, and real-time communication.

## Features

### User Features
- User registration and authentication
- Astrologer discovery and selection
- Online consultation booking (chat, call, video)
- Online puja booking
- E-commerce store for astrology products
- Wallet system for payments
- Transaction history
- Feedback and rating system
- Multi-language support (English, Hindi)

### Astrologer Features
- Astrologer registration and profile management
- Specialization management
- Session management
- Availability status updates
- Earnings and withdrawal management
- Document verification system

### Admin Features
- Dashboard with analytics
- User management
- Astrologer management and verification
- Order management
- Store product management
- Puja service management
- Transaction monitoring
- Platform fee configuration
- Settings management

## Technology Stack

### Backend
- PHP 8.2+
- Laravel 11.9
- Laravel Sanctum (API Authentication)
- MySQL Database

### Frontend
- Blade Templates
- JavaScript
- Chart.js for analytics
- Vite for asset bundling

### Third-Party Integrations
- Razorpay (Payment Gateway)
- Google Meet (Video Conferencing)
- Agora (Real-time Communication)
- Firebase (Push Notifications)
- Google Calendar (Scheduling)
- Google Translate API (Translation Services)
- Pusher (Real-time Broadcasting)

### Additional Libraries
- PHPSpreadsheet (Excel operations)
- Guzzle HTTP Client

## Requirements

- PHP >= 8.2
- Composer
- Node.js and NPM
- MySQL 5.7+ or MariaDB 10.3+
- Web Server (Apache/Nginx)
- SSL Certificate (for production)

## Installation

### 1. Clone the Repository

```
git clone <repository-url>
cd "9 - aws"
```

### 2. Install PHP Dependencies

```
composer install
```

### 3. Install Node Dependencies

```
npm install
```

### 4. Environment Configuration

Copy the `.env.example` file to `.env`:

```
cp .env.example .env
```

Generate application key:

```
php artisan key:generate
```

Configure your `.env` file with the following:

- Database credentials
- Mail configuration
- Razorpay keys
- Google API credentials
- Firebase configuration
- Agora credentials
- Pusher credentials
- Application URL

### 5. Database Setup

Run migrations:

```
php artisan migrate
```

Seed the database (optional):

```
php artisan db:seed
```

### 6. Storage Link

Create symbolic link for storage:

```
php artisan storage:link
```

### 7. Build Assets

For development:

```
npm run dev
```

For production:

```
npm run build
```

### 8. Start Development Server

```
php artisan serve
```

## Project Structure

```
app/
├── Agora/              # Agora video call integration
├── Console/            # Artisan commands
├── Events/             # Event classes
├── Exceptions/         # Exception handlers
├── Http/
│   ├── Controllers/    # Application controllers
│   ├── Middleware/     # Custom middleware
│   └── Sql/            # SQL queries
├── Jobs/               # Queue jobs
├── Listeners/          # Event listeners
├── Mail/               # Email templates
├── Models/             # Eloquent models
│   ├── Admin/
│   ├── API/
│   ├── Astrologer/
│   ├── User/
│   ├── Store/
│   └── Wallet/
└── Providers/          # Service providers

config/                 # Configuration files
database/
├── migrations/         # Database migrations
├── seeders/           # Database seeders
└── Sql/               # SQL scripts

public/                 # Public assets
resources/
├── views/              # Blade templates
├── js/                 # JavaScript files
└── css/                # Stylesheets

routes/
├── api.php            # API routes
├── web.php            # Web routes
└── admin.php          # Admin routes
```

## API Documentation

Postman collection is available at:
- `ASTRO - VIGYA (API).postman_collection.json`

Import this collection into Postman to explore the API endpoints.

## Key Models

### User Models
- User: Main user model
- Models/User/: User-related models

### Astrologer Models
- Models/Astrologer/: Astrologer profile and related models

### Store Models
- Models/Store/: E-commerce product and order models

### Wallet Models
- Models/Wallet/: Wallet, transaction, and recharge models

## Database Migrations

Run migrations to set up the database schema:

```
php artisan migrate
```

To rollback migrations:

```
php artisan migrate:rollback
```

## Seeding

Seed initial data:

```
php artisan db:seed
```

Or seed specific seeders:

```
php artisan db:seed --class=AdminLoginSeeder
php artisan db:seed --class=SettingSeeder
php artisan db:seed --class=StateSeeder
```

## Queue Jobs

The application uses Laravel queues for background processing. Configure your queue driver in `.env`:

```
QUEUE_CONNECTION=database
```

Process queues:

```
php artisan queue:work
```

## Broadcasting

Real-time features use Laravel Broadcasting with Pusher. Configure in `.env`:

```
BROADCAST_DRIVER=pusher
```

## Testing

Run tests:

```
php artisan test
```

Or use PHPUnit:

```
vendor/bin/phpunit
```

## Code Style

The project uses Laravel Pint for code formatting:

```
./vendor/bin/pint
```

## Security

- Use HTTPS in production
- Keep dependencies updated
- Regularly review and update API keys
- Implement rate limiting for API endpoints
- Validate and sanitize all user inputs
- Use prepared statements for database queries

## Deployment

### Production Checklist

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Optimize application:

```
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

4. Build production assets:

```
npm run build
```

5. Set proper file permissions
6. Configure web server (Apache/Nginx)
7. Set up SSL certificate
8. Configure queue workers
9. Set up scheduled tasks (cron jobs)

### Scheduled Tasks

Add to crontab:

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Environment Variables

Key environment variables to configure:

- `APP_NAME`: Application name
- `APP_ENV`: Environment (local, production)
- `APP_KEY`: Application encryption key
- `DB_*`: Database configuration
- `MAIL_*`: Mail configuration
- `RAZORPAY_*`: Razorpay payment gateway keys
- `GOOGLE_*`: Google API credentials
- `FIREBASE_*`: Firebase configuration
- `AGORA_*`: Agora credentials
- `PUSHER_*`: Pusher configuration

## Support

For issues, questions, or contributions, please refer to the project repository or contact the development team.

## License

This project is licensed under the MIT License.

## Changelog

See `CHANGELOG.md` for version history and updates.

