# Lead Management System (LMS)

A Laravel-based web application for managing leads and lead requests with Microsoft authentication integration.

## Features

- Microsoft OAuth2 Authentication
- Lead Management
- Lead Request Creation and Approval Workflow
- Role-Based Access Control
- Lead Category Management
- API Integration with LeadSquared
- Phone Number Validation using intl-tel-input
- DataTables Integration
- Session Management

## Technical Stack

- PHP 8.1+
- Laravel 10.x
- MySQL/PostgreSQL Database
- Bootstrap 5.3
- jQuery + DataTables
- Axios for HTTP requests
- Laravel Mix/Vite for asset compilation

## Prerequisites

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- Web Server (Apache/Nginx)

## Installation

1. Clone the repository:
```sh
git clone <repository-url>
cd lead_ms
```

2. Install PHP dependencies:
```sh
composer install
```

3. Install JavaScript dependencies:
```sh
npm install
```

4. Configure environment:
```sh
cp .env.example .env
php artisan key:generate
```

5. Configure your database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Run migrations:
```sh
php artisan migrate
```

7. Compile assets:
```sh
npm run dev
```

## Configuration

### Microsoft OAuth

Configure Microsoft OAuth credentials in `.env`:
```
MICROSOFT_TENANTID=your_tenant_id
MICROSOFT_CLIENTID=your_client_id
MICROSOFT_CLIENT_SECRET=your_client_secret
```

### LeadSquared Integration

Configure LeadSquared API credentials in `.env`:
```
LS_URL=your_leadsquared_url
LS_ACCESS_KEY=your_access_key
LS_SECRET_KEY=your_secret_key
LS_GR_URL=your_gr_url
LS_GR_ACCESS_KEY=your_gr_access_key
LS_GR_SECRET_KEY=your_gr_secret_key
```

## Development

For development, run:
```sh
npm run watch
```

## Testing

Run PHPUnit tests:
```sh
php artisan test
```

## Security

- CSRF Protection enabled
- Session security measures implemented
- Microsoft OAuth2 authentication
- Role-based access control using spatie/laravel-permission
- IP-based access control using wikimedia/ip-set

## License

MIT License

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on our code of conduct and the process for submitting pull requests.