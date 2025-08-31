# Recipe Management System

A comprehensive Laravel-based recipe management application that allows users to create, manage, and share their favorite recipes with both web interface and API functionality.

![Recipe Management System](public/images/hero-image.jpg)

## 🍳 Features

### Web Interface
- **Recipe Dashboard** - Complete CRUD operations for recipe management
- **Public Recipe Browser** - Beautiful public interface to browse all recipes
- **Recipe Details** - Detailed view with ingredients, steps, and images
- **Search Functionality** - Search recipes by name
- **Image Upload** - Upload and manage recipe images
- **User Authentication** - Secure admin login system
- **Responsive Design** - Mobile-friendly interface

### API Endpoints
- **Recipe API** - Get all recipes via REST API
- **Favorites System** - Device-based favorites management
- **Like/Unlike** - Add or remove recipes from favorites
- **Favorites Count** - Get like count for any recipe

### Core Functionality
- Recipe creation with name, description, ingredients, and cooking steps
- Image management with automatic file handling
- Device-based favorites system (no user registration required for likes)
- Admin dashboard for recipe management
- Public website for recipe browsing

## 🛠️ Tech Stack

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL/SQLite
- **Assets**: Vite for asset compilation
- **Authentication**: Laravel's built-in auth system

## 📦 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/recipe-management-system.git
   cd recipe-management-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Update `.env` file with your database credentials
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=recipe_ms
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

The application will be available at `http://localhost:8000`

## 🚀 Usage

### Admin Dashboard
1. Visit `/login` to access the admin dashboard
2. Use the dashboard to create, edit, and delete recipes
3. Upload images for recipes
4. Search through existing recipes

### Public Website
- Browse recipes at `/home` (shows latest 6 recipes)
- View all recipes at `/all-recipes`
- View recipe details at `/show/{id}`
- Visit `/about` and `/contact` pages

## 🛡️ Authentication

The system includes admin authentication for recipe management. Only authenticated users can:
- Create new recipes
- Edit existing recipes
- Delete recipes
- Access the admin dashboard

## 📸 Screenshots

The application includes sample recipe images in the `public/images/` directory showcasing various dishes and cooking styles.


## 👨‍💻 Author

**Ibrahim Hany**
- GitHub: [@ibrahimhanyattia](https://github.com/ibrahimhanyattia)

---

Built with ❤️ using Laravel Framework
