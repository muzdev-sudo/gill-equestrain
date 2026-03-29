# 🐴 Gill Equestrain - E-Commerce Store

Welcome to the **Gill Equestrain** project! This is a complete, modern e-commerce application built on the Laravel 12 framework. The project is designed specifically to showcase and sell equestrian products online, offering a seamless and beautiful shopping experience for customers.

## 🌟 Key Features

- **Multilingual Storefront:** Supports multiple languages to cater to a diverse customer base.
- **Shopping Cart & Checkout:** Fully functional cart system allowing users to add/remove products and proceed to a secure checkout.
- **Secure Admin Dashboard:** A dedicated and protected admin area (`/admin`) for store owners to:
  - Add, update, and delete Categories.
  - Manage Product inventory.
  - Review and update incoming customer Orders.
- **Modern Frontend UI:** Built using a combination of **Bootstrap 5**, **Tailwind CSS**, and **Sass**, bundled with **Vite** for blazing fast performance.
- **Automatic Image Optimization:** Uses the `spatie/laravel-image-optimizer` package to automatically reduce image sizes without losing quality, ensuring fast page load speeds.

## 🛠️ Tech Stack

- **Backend Framework:** Laravel 12 (PHP 8.2+)
- **Frontend Tools:** Blade Templating, Bootstrap 5, Tailwind CSS, SCSS, Vite
- **Database:** SQLite (Default) / Ready for MySQL or PostgreSQL
- **Authentication:** Custom Laravel UI Auth scaffolding (Admin Registration intentionally disabled for security)

## 🚀 Getting Started (Local Development)

If you wish to run this project locally, follow these steps:

1. Clone the repository:
   ```bash
   git clone <repository-url>
   ```
2. Navigate to the project directory:
   ```bash
   cd gill-equestrain
   ```
3. Install PHP dependencies:
   ```bash
   composer install
   ```
4. Install NPM dependencies:
   ```bash
   npm install
   ```
5. Set up your environment file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
6. Run database migrations:
   ```bash
   php artisan migrate
   ```
7. Start the local development server and Vite asset compiler:
   ```bash
   npm run dev
   ```

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
