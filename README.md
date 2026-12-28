# Personal Portfolio with Admin Dashboard

A personal portfolio web application built with **Laravel, Vue 3, Inertia.js, TypeScript, Tailwind CSS, and PostgreSQL**. It includes a public portfolio page and a protected admin dashboard for managing projects.

## Features

### Public Portfolio
- Displays personal profile and introduction.
- Shows technical skills.
- Displays the latest saved projects.
- Updates automatically when projects are added, edited, or deleted.

### Project Management Dashboard
- Add new projects.
- Edit existing projects.
- Delete projects with confirmation.
- Stores project information in the database.
- Uses Laravel Form Requests for server-side validation.

### Authentication and Security
- Laravel authentication.
- Protected dashboard and project management routes.
- Owner-only access control.
- Non-owner accounts receive a 403 Unauthorized response.

## Technologies Used

- Laravel 13
- Vue 3
- Inertia.js
- TypeScript
- Tailwind CSS
- PostgreSQL
- FormKit
- Git and GitHub

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- PostgreSQL

## Installation and Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/esapnorely3-cmd/ProjectPortfolio.git
   cd ProjectPortfolio
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install JavaScript dependencies:

   ```bash
   npm install
   ```

4. Create the environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your PostgreSQL database in the `.env` file:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=personal_portfolio_db
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   ```

   Create the database in PostgreSQL before running migrations.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Create an owner account using the registration page or Laravel Tinker. The first registered user should have ID 1 because the current owner middleware checks for user ID 1.

9. Start the development server:

   ```bash
   php artisan serve
   ```

10. In another terminal, run the frontend development server:

    ```bash
    npm run dev
    ```

11. Open the application:

    `http://127.0.0.1:8000`

## Application Pages

| Page | URL |
|---|---|
| Public Portfolio | `/` |
| Sign In | `/login` |
| Manage Projects | `/dashboard` |

## Testing Results

| Test | Expected Result |
|---|---|
| Add Project | Project is saved and displayed |
| Edit Project | Updated information is displayed |
| Delete Project | Project is removed |
| Empty Title Validation | Submission is rejected |
| Owner Login | Owner can access dashboard |
| Non-owner Access | 403 Unauthorized Access |
| Public Portfolio | Latest projects are displayed |

## GitHub Repository

[ProjectPortfolio](https://github.com/esapnorely3-cmd/ProjectPortfolio)

## Security Notes

- Do not upload your `.env` file or real passwords to GitHub.
- Use your own database credentials in the local environment.
- The owner account must be configured separately for each installation.

## Author

**ESAPN**

Personal Portfolio Project — IT 110
