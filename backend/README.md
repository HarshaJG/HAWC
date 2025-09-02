# CodeIgniter 4 REST API Backend

## Setup Instructions

1. Install dependencies:
   ```bash
   composer install
   composer require firebase/php-jwt
   ```
2. Configure `.env`:
   - Set database credentials
   - Set `JWT_SECRET=your_secret_key`
3. Run migrations:
   ```bash
   php spark migrate
   ```
4. Start server:
   ```bash
   php spark serve
   ```

## API Endpoints

- `POST /api/register` – Register user & teacher
- `POST /api/login` – Login, returns JWT
- `GET /api/users` – List users (JWT required)
- `GET /api/teachers` – List teachers (JWT required)

## Notes
- All protected endpoints require `Authorization: Bearer <token>` header.
- Passwords are hashed.
- User and teacher registration is atomic.

## Migration Files
- See `app/Database/Migrations/`
