# QuickHire - Backend API

A job posting and hiring platform REST API built with Laravel. QuickHire enables employers to post job listings, manage categories, and track applications through a robust backend API.

## Features

- **Job Posting Management**: Create, edit, and manage job postings
- **Job Categories**: Organize job postings by categories
- **Application Tracking**: Track and manage job applications
- **User Roles**: Support for different user roles (employers, applicants, admins)
- **Featured Jobs**: Highlight featured job listings
- **RESTful API**: Complete API endpoints for all operations
- **User Authentication**: Token-based API authentication

## Prerequisites

Before you begin, make sure you have the following installed:

- **PHP 8.1+** - [Download PHP](https://www.php.net/downloads)
- **Composer** - [Download Composer](https://getcomposer.org/)
- **MySQL 5.7+** or **SQLite** - [Download MySQL](https://www.mysql.com/downloads/)
- **Git** - [Download Git](https://git-scm.com/)

## Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/shamimahmed82245/QuickHire.git
cd QuickHire
```

Or if you downloaded the ZIP file, extract it and navigate to the project directory.

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Create Environment File

Copy the example environment file and create your own:

```bash
copy .env.example .env
```

**For Windows (PowerShell):**

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quickhire
DB_USERNAME=root
DB_PASSWORD=
```

Or for SQLite:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

### 6. Create Database

If using MySQL, create the database first:

```bash
mysql -u root -p -e "CREATE DATABASE quickhire;"
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Seed the Database (Optional)

To populate the database with sample data:

```bash
php artisan db:seed
```

## Running the Application

### Start Development Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

### Production Setup

```bash
php artisan optimize
```

## API Documentation

This project includes a Postman collection for API testing:

- Import `QuickHire.postman_collection.json` into Postman
- Configure your API base URL in Postman environment
- All API endpoints are documented with examples

## Common Commands

```bash
# Run tests
php artisan test

# Clear application cache
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Refresh database with seeding
php artisan migrate:refresh --seed

# Create a new migration
php artisan make:migration create_table_name

# Create a new model
php artisan make:model ModelName

# Create a new controller
php artisan make:controller ControllerName
```

## Project Structure

```
QuickHire/
├── app/
│   ├── Http/              # API Controllers and Requests
│   ├── Models/            # Eloquent Models
│   └── Providers/         # Service Providers
├── bootstrap/             # Bootstrap files
├── config/                # Configuration files
├── database/
│   ├── migrations/        # Database migrations
│   ├── factories/         # Model factories
│   └── seeders/          # Database seeders
├── routes/
│   ├── api.php           # API routes
│   └── web.php           # Web routes
├── storage/              # Log and cache files
├── tests/                # Test files
└── public/               # Public directory
```

## Troubleshooting

### Port Already in Use

If port 8000 is already in use, specify a different port:

```bash
php artisan serve --port=8001
```

### Permission Issues (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
```

### Database Connection Error

- Ensure MySQL server is running
- Verify database credentials in `.env` file
- Check that the database exists

### Missing Dependencies

Re-install dependencies:

```bash
composer install
npm install
```

### Clear Cache Issues

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

## Development Tips

- Check `storage/logs/laravel.log` for application errors
- Run `php artisan tinker` for interactive PHP shell
- Use `php artisan make:request` to create form request classes
- Use `php artisan make:resource` to create API resource classes
- Test API endpoints using the Postman collection

## License

The QuickHire project is licensed under the MIT license. See LICENSE file for details.

## Support

For issues or questions, please create an issue on GitHub or contact the development team.
