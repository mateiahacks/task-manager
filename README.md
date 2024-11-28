# TODO Application 📋

A feature-rich TODO application built with **Laravel**. This application allows users to manage tasks efficiently with features such as sorting, profile management, and customizable website appearance.

## Features 🚀

- **User Management**
  - Create users using the command: `php artisan user:create`.
  - Secure login system.
  - Update profile details:  
    - Change password.  
    - Update profile image.  
    - Update cover image for the website.

- **Task Management**
  - Add, edit, and delete tasks.
  - Sort tasks by:
    - **Creation Date**  
    - **Due Date**  

## Prerequisites

- **PHP** >= 8.2  
- **Composer** >= 2.0  
- **Laravel** >= 10.0  
- A supported database (MySQL, SQLite, etc.)

## Installation 🛠️

1. Clone the repository:  
```bash
   git clone https://github.com/RedberryInternship/mate-giorbelidze-todo.git
   cd todo-application
```

1. Install dependencies:
```bash
    composer install
    npm install
    npm run build
    cp .env.example .env
    php artisan key:generate
    php artisan storage:link
    touch database/database.sqlite
```

1. Database migrations and seeding:
```bash
    php artisan migrate
    php artisan db:seed
```

1. Start the development server:
```bash
    php artisan serve   
```
## Usage 💻

1. Create a new user:
```bash
    php artisan user:create
```
2.  Log in with the created credentials