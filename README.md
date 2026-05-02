# Planna Admin Backend & React Frontend

A complete e-commerce solution with Laravel backend and React/Next.js frontend for managing stores, products, orders, and users.

## Project Overview

This project consists of two main components:

1. **Backend (Laravel)**: Located in `app/` directory
   - RESTful API server
   - Database management
   - Authentication and authorization
   - Business logic and data processing

2. **Frontend (React/Next.js)**: Located in `React/` directory
   - User interface
   - API communication
   - State management
   - Responsive design

## Tech Stack

### Backend (Laravel)
- PHP 8.1+
- Laravel Framework
- MySQL Database
- JWT Authentication
- RESTful API Design

### Frontend (React)
- React 19+
- Next.js 15+
- Material-UI (MUI)
- Redux Toolkit
- Axios for API calls
- React Query for data fetching

## Quick Start

### Prerequisites
- PHP 8.1+
- Node.js 14+
- MySQL 5.7+
- Composer
- npm or yarn

### Installation

1. **Clone the project**
   ```bash
   git clone <repository-url>
   cd planna
   ```

2. **Setup Backend (Laravel)**
   ```bash
   cd app
   composer install
   cp .env.example .env
   php artisan key:generate
   # Configure database in .env file
   php artisan migrate
   php artisan serve
   ```
   Backend will be available at `http://localhost:8000`

3. **Setup Frontend (React)**
   ```bash
   cd ../React
   npm install --legacy-peer-deps
   # Environment is pre-configured
   npm run dev
   ```
   Frontend will be available at `http://localhost:3000`

## Project Structure

```
planna/
├── app/                    # Laravel Backend
│   ├── Http/
│   │   ├── Controllers/    # API Controllers
│   │   └── Middleware/     # Authentication & Validation
│   ├── Models/             # Eloquent Models
│   ├── routes/             # API Routes
│   └── database/           # Migrations & Seeds
├── React/                  # React Frontend
│   ├── pages/              # Next.js Pages
│   ├── src/
│   │   ├── components/     # React Components
│   │   ├── api-manage/     # API Configuration
│   │   ├── redux/          # State Management
│   │   └── styles/         # Styling
│   └── public/             # Static Assets
└── README.md
```

## API Endpoints

The backend provides comprehensive API endpoints for:

- **Authentication**: Login, registration, password reset
- **Products**: CRUD operations, categories, reviews
- **Stores**: Store management, store details
- **Orders**: Order placement, tracking, management
- **Users**: Customer management, profiles
- **Admin**: Dashboard, reports, settings
- **React Landing Page**: `/api/v1/react-landing-page` - Provides all configuration data for the React frontend

## Environment Configuration

### Backend (.env)
```env
APP_NAME=Planna
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=planna
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=null
MAIL_FROM_NAME="${APP_NAME}"
```

### Frontend (.env.local)
```env
NEXT_PUBLIC_BASE_URL=http://localhost:8000
NEXT_CLIENT_HOST_URL=http://localhost:3000
```

## Features

### Backend Features
- User authentication with JWT
- Role-based access control
- Product and category management
- Order processing and tracking
- Store management
- File upload and management
- Email notifications
- API rate limiting

### Frontend Features
- Responsive design
- Multi-language support
- Real-time updates
- Shopping cart functionality
- User profiles and settings
- Order tracking
- Admin dashboard
- Dark/light theme support

## Development

### Backend Development
```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Generate API documentation
php artisan l5-swagger:generate
```

### Frontend Development
```bash
# Start development server
npm run dev

# Build for production
npm run build

# Run tests
npm test

# Lint code
npm run lint
```

## API Documentation

Access the API documentation at:
- Local: `http://localhost:8000/api/documentation`
- Swagger UI interface for all available endpoints

## Testing

### Backend Tests
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter UserTest
```

### Frontend Tests
```bash
# Run tests
npm test

# Run tests with coverage
npm run test:coverage
```

## Deployment

### Backend Deployment
1. Set `APP_ENV=production` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Configure web server (Apache/Nginx)

### Frontend Deployment
1. Build the application: `npm run build`
2. Serve the `out` directory or deploy to Vercel/Netlify
3. Configure environment variables

## Troubleshooting

### Common Issues

1. **Port conflicts**: Change ports in `.env` files
2. **Database connection**: Verify MySQL is running and credentials are correct
3. **CORS errors**: Ensure frontend and backend URLs are correctly configured
4. **Missing dependencies**: Run `composer install` and `npm install`

### Getting Help

- Check the API documentation
- Review error logs in `storage/logs/`
- Use Laravel Telescope for debugging
- Check browser console for frontend errors

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions:
- Create an issue on GitHub
- Check the documentation
- Review the API endpoints