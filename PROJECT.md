# St. Daniel Comboni College - Management System

A Laravel 12 based student registration and college management system for St. Daniel Comboni College.

## Tech Stack

- **Framework**: Laravel 12.x
- **PHP**: ^8.2
- **Frontend**: Blade Templates, Tailwind CSS 4.x, Vite
- **Database**: MySQL/SQLite (configurable)
- **Key Packages**: barryvdh/laravel-dompdf

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── RegistrationController.php    # Student registration management
│   │   ├── StudentAuthController.php     # Student authentication
│   │   ├── StaffAuthController.php       # Staff authentication
│   │   ├── StaffDashboardController.php  # Main staff dashboard
│   │   ├── AccountantController.php      # Fee & invoice management
│   │   ├── SecretaryController.php       # Secretary office functions
│   │   ├── ChancellorController.php      # Chancellor approvals
│   │   ├── CourseController.php          # Course CRUD
│   │   ├── CategoryController.php        # Program categories
│   │   ├── NewsController.php            # Announcements/news
│   │   └── SettingsController.php        # System settings
│   ├── Models/
│   │   ├── Registration.php              # Student registrations
│   │   ├── User.php                      # Auth users
│   │   ├── Staff.php                     # Staff members
│   │   ├── Course.php                    # Academic programs
│   │   ├── Category.php                  # Course categories
│   │   ├── InvoiceRequest.php            # Payment invoices
│   │   └── ControlNumber.php             # Payment control numbers
│   └── Middleware/
│       ├── StudentAuth.php               # Student auth middleware
│       └── StaffRole.php                 # Role-based access
├── database/
│   └── migrations/                       # 30+ migrations
├── resources/
│   └── views/
│       ├── college/                      # Public college pages
│       └── staff/                        # Staff dashboard views
└── routes/
    └── web.php                           # All routes
```

## Database Models

| Model | Table | Key Fields |
|-------|-------|------------|
| User | users | name, email, password |
| Staff | staff | name, email, password, role (admin, secretary, accountant, chancellor, vice_chancellor, admission) |
| Registration | registrations | first_name, last_name, email, phone, course_id, status (pending, accepted, rejected, enrolled) |
| Course | courses | name, description, fee, semester, is_active |
| Category | categories | name, description, is_active |
| InvoiceRequest | invoice_requests | student_id, amount, status (pending, approved, paid) |
| ControlNumber | control_numbers | invoice_id, control_number |
| News | news | title, content, published_at |

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate

# Development server
npm run dev          # Vite dev server (port 5173)
php artisan serve    # Laravel server (port 8000)
```

## Development Commands

| Command | Description |
|---------|-------------|
| `php artisan serve` | Start development server |
| `npm run dev` | Start Vite dev server |
| `npm run build` | Build frontend assets |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:fresh --seed` | Fresh database with seeding |
| `php artisan test` | Run PHPUnit tests |
| `php artisan pint` | Format code with Laravel Pint |

## Routes Overview

### Public Routes
- `/` - Home page
- `/about/*` - About pages
- `/admission/*` - Admission information
- `/programs` - Course catalog
- `/facilities` - Campus facilities

### Student Routes (`/student-auth` middleware)
- `/student-dashboard` - Student portal
- `/registration` - Submit registration
- `/student/profile` - Profile management
- `/student/academic` - Academic records
- `/student/fees` - Fee payments

### Staff Routes (`/staff-role` middleware)
- `/dashboard` - Staff dashboard (all roles)
- `/admission/*` - Admission management (admin, admission)
- `/secretary/*` - Secretary office (admin, secretary)
- `/accountant/*` - Finance office (admin, accountant)
- `/chancellor/*` - Governance (admin, chancellor, vice_chancellor)

## Key Features

- **Student Registration**: Online application with document upload
- **Role-Based Access**: Admin, Secretary, Accountant, Chancellor, Vice Chancellor, Admission staff
- **Course Management**: Program catalog with categories
- **Fee Management**: Invoice generation and payment tracking
- **Document Verification**: Student document approval workflow
- **Internal Messaging**: Staff messaging system
- **Announcement System**: News and notifications

## Environment Variables (.env)

```env
APP_NAME="St. Daniel College"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stdaniel
DB_USERNAME=root
DB_PASSWORD=

# For Vite
VITE_APP_URL="${APP_URL}"
```

## Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage
```

## Code Style

- Follows PSR-12 coding standards
- Use `php artisan pint` for code formatting
- PHPDoc comments on classes and public methods

## Troubleshooting

**Blank page after migration**: Check storage/logs/laravel.log for errors

**Vite not loading styles**: Ensure `npm run dev` is running and APP_URL is correct

**Auth issues**: Clear cookies and run `php artisan migrate:fresh` for clean slate