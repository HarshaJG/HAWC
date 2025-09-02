# HAWC - Full-Stack Intern Interview Task

A complete full-stack web application built with **CodeIgniter 4** (Backend) and **ReactJS** (Frontend) featuring user authentication, teacher management, and JWT-based security.

## 🚀 Features

### Backend (CodeIgniter 4)
- **RESTful API** with JWT authentication
- **User Registration & Login** with secure password hashing
- **Teacher Management** with user relationship
- **Database Migration** files for easy setup
- **CORS Support** for cross-origin requests

### Frontend (ReactJS)
- **Modern React** with hooks and functional components
- **React Router** for navigation
- **Bootstrap UI** for responsive design
- **JWT Token Management** with localStorage
- **Protected Routes** with authentication
- **Data Tables** for users and teachers display

## 📁 Project Structure

```
HAWC/
├── backend/                 # CodeIgniter 4 API
│   ├── app/
│   │   ├── Controllers/     # API Controllers
│   │   ├── Models/         # Database Models
│   │   ├── Filters/        # JWT Authentication Filter
│   │   ├── Config/         # Routes and Configuration
│   │   └── Database/       # Migration Files
│   ├── composer.json       # PHP Dependencies
│   └── README.md           # Backend Setup Guide
├── frontend/               # ReactJS Application
│   ├── src/
│   │   ├── pages/          # React Pages
│   │   ├── services/       # API Service Layer
│   │   ├── App.js          # Main App Component
│   │   └── index.js        # Entry Point
│   ├── package.json        # Node Dependencies
│   └── README.md           # Frontend Setup Guide
└── README.md               # Main Project Documentation
```

## 🛠️ Tech Stack

### Backend
- **Framework:** CodeIgniter 4
- **Database:** MySQL
- **Authentication:** JWT (JSON Web Tokens)
- **Language:** PHP 8.4+

### Frontend
- **Framework:** ReactJS 18
- **Routing:** React Router
- **HTTP Client:** Axios
- **UI Framework:** Bootstrap 5
- **Language:** JavaScript (ES6+)

## 📊 Database Schema

### auth_user table
- `id` (Primary Key)
- `email` (Unique)
- `first_name`
- `last_name`
- `password` (Hashed)
- `created_at`, `updated_at`

### teachers table
- `id` (Primary Key)
- `user_id` (Foreign Key → auth_user.id)
- `university_name`
- `gender` (enum: male, female, other)
- `year_joined`
- `created_at`, `updated_at`

## 🚀 Quick Start

### Prerequisites
- **PHP 8.4+** with extensions: `openssl`, `intl`, `json`, `curl`
- **Composer** (PHP package manager)
- **Node.js 16+** and **npm**
- **MySQL** database server
- **Git**

### Backend Setup

1. **Navigate to backend directory:**
   ```bash
   cd backend
   ```

2. **Install dependencies:**
   ```bash
   composer install
   composer require firebase/php-jwt
   ```

3. **Configure environment:**
   ```bash
   cp env .env
   # Edit .env with your database credentials
   ```

4. **Run migrations:**
   ```bash
   php spark migrate
   ```

5. **Start development server:**
   ```bash
   php spark serve
   ```
   Backend will be available at `http://localhost:8080`

### Frontend Setup

1. **Navigate to frontend directory:**
   ```bash
   cd frontend
   ```

2. **Install dependencies:**
   ```bash
   npm install
   ```

3. **Start development server:**
   ```bash
   npm start
   ```
   Frontend will be available at `http://localhost:3000`

## 🔌 API Endpoints

### Authentication
- `POST /api/register` - Register user and teacher
- `POST /api/login` - Login user (returns JWT)

### Protected Routes (JWT Required)
- `GET /api/users` - List all users
- `GET /api/teachers` - List all teachers with user details

### Request Examples

**Register User & Teacher:**
```json
POST /api/register
{
  "email": "john@example.com",
  "first_name": "John",
  "last_name": "Doe",
  "password": "password123",
  "university_name": "MIT",
  "gender": "male",
  "year_joined": 2020
}
```

**Login:**
```json
POST /api/login
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

## 🔐 Authentication Flow

1. **Register:** Creates both user and teacher records in a single transaction
2. **Login:** Validates credentials and returns JWT token
3. **Protected Access:** Include JWT in `Authorization: Bearer <token>` header
4. **Frontend Storage:** Token stored in localStorage for persistent sessions

## 🎨 UI Features

- **Responsive Design** with Bootstrap
- **Navigation Bar** with route links
- **Form Validation** for registration and login
- **Data Tables** for displaying users and teachers
- **Error Handling** with user-friendly messages
- **Loading States** for better UX

## 🔧 Development

### Adding New Features
1. **Backend:** Add new controllers in `app/Controllers/`
2. **Frontend:** Add new pages in `src/pages/`
3. **Database:** Create migrations in `app/Database/Migrations/`

### Code Structure
- **Clean Architecture** with separation of concerns
- **Reusable Components** for maintainability
- **API Service Layer** for centralized HTTP requests
- **JWT Middleware** for route protection

## 🚀 Deployment

### Backend Deployment
1. Upload files to web server
2. Point document root to `public/` folder
3. Configure database and environment variables
4. Run migrations on production database

### Frontend Deployment
1. Build production assets: `npm run build`
2. Upload `build/` folder contents to web server
3. Configure API base URL for production

## 🤝 Contributing

1. Fork the repository
2. Create feature branch: `git checkout -b feature-name`
3. Commit changes: `git commit -m 'Add feature'`
4. Push to branch: `git push origin feature-name`
5. Submit pull request

## 📝 Notes

- **Security:** Passwords are hashed using PHP's `password_hash()`
- **CORS:** Configured for cross-origin requests
- **Error Handling:** Comprehensive error responses
- **Validation:** Both frontend and backend validation
- **Database:** Foreign key constraints for data integrity

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Harsha** - [GitHub](https://github.com/HarshaJG)

---

**Built with ❤️ for intern interview demonstration**
