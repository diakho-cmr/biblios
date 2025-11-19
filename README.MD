# 📚 Virtual Library — Symfony Learning Project

[![Symfony](https://img.shields.io/badge/Symfony-7.x-000000?logo=symfony&logoColor=white)](https://symfony.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Doctrine](https://img.shields.io/badge/Doctrine-ORM-orange)](https://www.doctrine-project.org/)
[![Twig](https://img.shields.io/badge/Twig-Template%20Engine-green)](https://twig.symfony.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

---

## 🎯 About the Project

**Virtual Library** is a hands-on **Symfony learning project** that demonstrates how to build a complete web application from scratch.

It’s inspired by and built while following the free **OpenClassrooms course**:  
👉 [**Build a website using the Symfony 7 framework**](https://openclassrooms.com/fr/courses/8264046-construisez-un-site-web-a-laide-du-framework-symfony-7)

The app manages:
- 📘 **Books** (CRUD, search, pagination)
- ✍️ **Authors** (linked to books)
- 🏢 **Publishers**
- 🧩 **Book statuses** (using PHP Enums)
- and integrates all the **core Symfony components**.

This project is designed as a **practical training exercise** to understand the essentials of Symfony while following best practices and clean architecture.

---

## 🧠 Learning Goals

- Understand the **Symfony directory structure**
- Use **Doctrine ORM** for database management
- Create and validate **forms**
- Work with **Twig** templates
- Implement **pagination** (PagerFanta)
- Configure services and routing
- Manage **Enums** and translations
- Practice **realistic full-stack development**

---

## 🏗️ Tech Stack

| Component | Description |
|------------|--------------|
| **Symfony 7.x** | PHP Framework |
| **PHP 8.2+** | Backend language |
| **Doctrine ORM** | Database abstraction |
| **Twig** | Template engine |
| **Bootstrap 5** | Frontend styling |
| **PagerFanta** | Pagination system |
| **Composer** | Dependency manager |
| **SQLite / MySQL** | Database |

---

## ⚙️ Installation & Setup

### 1️⃣ Clone the repository

```bash
git clone https://github.com/your-username/virtual-library.git
cd virtual-library
```

### 2️⃣ Install dependencies

```bash
composer install
```

### 3️⃣ Configure environment variables
```bash
cp .env .env.local
```
Edit your .env.local according to your setup:
```
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
# Or for MySQL:
# DATABASE_URL="mysql://user:password@127.0.0.1:3306/library"
```

### 4️⃣ Create the database and run migrations
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

```

### 5️⃣ (Optional) Load sample data
```bash
php bin/console doctrine:fixtures:load
```

### 6️⃣ Start the local web server
```bash
symfony serve
```
To clear cache :
```bash
symfony console cache:clear
```

To stop local server :
```bash
symfony server:stop
```

## 🧑‍💻 Contributors

Diakho Camara — Developer

Based on the OpenClassrooms course **Build a website using the Symfony 7 framework**