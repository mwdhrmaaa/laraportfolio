# Laravel Portfolio - Universal Monolith

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

A professional portfolio application built with strict adherence to the **Universal Monolith Architecture**. This project serves as a showcase of personal work while demonstrating scalable, maintainable application design patterns.

---

## 🗺️ Concept Map

### Background
In the competitive software development landscape, a personal portfolio is essential. However, most portfolios are simple static sites. This project aims to bridge the gap by providing a dynamic, content-managed platform that not only displays work but allows for real-time updates and administration.

### Objectives
1.  **Professional Presence**: Create a high-quality, visually stunning showcase for projects and skills.
2.  **Content Authority**: Enable full control over portfolio content via a robust Admin Panel.
3.  **Architectural Demonstrator**: Serve as a reference implementation for the "Universal Monolith" standard.

### Entities Architecture
The application data model is designed for flexibility and clarity.

```mermaid
erDiagram
    User ||--o{ Post : writes
    User ||--o{ Project : creates
    category ||--o{ Post : categorizes
    category ||--o{ Project : categorizes
    Post }|--|{ Tag : tagged_with
    Project }|--|{ Tag : tagged_with
    User ||--o{ Message : receives
    
    User {
        string name
        string email
        string password
        string role
    }
    Project {
        string title
        string slug
        text description
        string thumbnail
        string demo_url
        string repo_url
        date published_at
    }
    Post {
        string title
        string slug
        text content
        boolean is_published
    }
    Message {
        string sender_name
        string sender_email
        text body
        boolean is_read
    }
    Setting {
        string key
        text value
        string type
    }
```

### Features Breakdown
- **Public Core**
    - **Landing Page**: Dynamic hero section, featured projects, and skill grid.
    - **Portfolio Grid**: Filterable project gallery with detailed case study views.
    - **Blog**: Technical articles with markdown support.
    - **Contact**: Secure messaging form.
- **Admin Panel**
    - Dashboard with analytics.
    - CRUD management for Projects, Posts, Categories, and Tags.
    - Inbox for contact form inquiries.
    - **Dynamic Settings**: Update site title, SEO meta, and social links without code changes.

### Tech Stack
- **Framework**: Laravel 12 (Universal Monolith Pattern)
- **Database**: SQLite
- **Frontend**: Blade + Vanilla CSS / Tailwind CSS v4
- **Scripting**: Native JavaScript (No heavy JS frameworks unless required)

---

## 🏗️ Architecture & Standards

This project follows the **Universal Monolith** standards. All contributors must adhere to these rules.

### 1. Directory Structure (Scope-First, Domain-Second)
We do not use flat structures. Logic is organized by **Access Scope** (Who) then **Domain** (What).

```text
app/Http/Controllers/
├── Admin/                          <-- Scope: Admin Panel
│   ├── DashboardController.php
│   ├── Portfolio/                  <-- Domain: Portfolio Management
│   │   ├── ProjectController.php
│   │   └── CategoryController.php
│   └── Blog/                       <-- Domain: Blog Management
│       └── PostController.php
└── Public/                         <-- Scope: Public Front-end
    ├── HomeController.php
    └── ProjectController.php
```

### 2. Naming Conventions

| Element | Format | Example |
| :--- | :--- | :--- |
| **Controller** | PascalCase | `ProjectController` |
| **Model** | PascalCase | `Project` |
| **Table** | snake_case (plural) | `projects` |
| **Route Name** | kebab.dot | `admin.projects.index` |
| **Variable** | snake_case | `$project_list` |

### 3. The "One-Line" Routing Rule
**No Closures** in route files. Every route must be a single line pointing to a Controller method.

**✅ Correct:**
```php
Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
```

**❌ Incorrect:**
```php
Route::get('projects', function() {
    return view('projects');
});
```

---

## 🚀 Setup Instructions

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/mwdhrmaaa/laraportfolio.git
    cd laraportfolio
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    touch database/database.sqlite
    ```

4.  **Migrate & Seed**
    ```bash
    php artisan migrate
    ```

5.  **Run Development Server**
    ```bash
    npm run dev
    # In a separate terminal
    php artisan serve
    ```
