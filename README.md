# TODO Application 📋

A feature-rich TODO application built with **Laravel**. This application allows users to manage tasks efficiently with features such as sorting, profile management, and customizable website appearance.

## Table of Contents
- [Features](#features-)
- [Prerequisites](#prerequisites-)
- [Installation](#installation)
- [Tech Stack](#tech-stack)
- [Usage](#usage-)
- [Resources](#resources-)
- [Production](#production)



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



## Prerequisites ✅

- **PHP** >= 8.2  
- **Composer** >= 2.0  
- **Laravel** >= 11.0  
- A supported database SQLite



## Tech Stack

- **Laravel@11.x** - back-end framework
- **Spatie Translatable** - package for translations 
- **Alpine.js** - javascript framework



## Installation

1. Clone the repository:  
```bash
   git clone https://github.com/RedberryInternship/mate-giorbelidze-todo.git
   cd todo-application
```

2. Install dependencies:
```bash
    composer install
    npm install
    npm run build
```

3. Set up the **.env** file: Copy the **.env.example** file and configure your database credentials.:
```bash
    cp .env.example .env
```

4.  Generate the application key:
```bash
    php artisan key:generate
```

5.  Link storage:
```bash
    php artisan storage:link
```

6. Create SQLite database and migrate:
```bash
    touch database/database.sqlite
    php artisan migrate
```

7. Optionally seed the database:
```bash
    php artisan db:seed
```

8. Start the development server:
```bash
    php artisan serve   
```


## Usage 💻

1. Create a new user:
```bash
    php artisan user:create
```
2.  Log in with the created credentials



## Resources 📚
1. Database schema
    - View database schema on [DrawSQL](https://drawsql.app/teams/anubis-3/diagrams/task-manager)
2. UI Design:
    - Explore the user interface design on [Figma](https://www.figma.com/design/HkL8NHL7914PBgdYb6D3zN/Laravel-Dev?node-id=0-1&node-type=canvas&t=CBwFtvYPFoGRUzgF-0).



## Production
https://task-manager.mate-giorbelidze.redberryinternship.ge/

**Test User:**
- mail: admin@mail.com
- password: admin123