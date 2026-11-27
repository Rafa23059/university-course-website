# University Course Website

A PHP and MySQL website for browsing university courses and sending enquiries, with a staff area for managing content. Built for a web programming assignment at the University of Northampton and run in Docker.

## Features

- Public pages listing subject areas and courses, with search by subject, type and duration, a part-time filter and pagination
- Enquiry form that anyone can submit, and a staff page for viewing enquiries and marking them as responded to, with pending ones kept at the top
- Staff logins with roles (SuperAdmin, Staff, Viewer)
- Only the SuperAdmin can add or delete staff accounts, and the SuperAdmin account itself cannot be deleted
- Logged-in staff can add, rename and delete subject areas and add courses

## Security

- **Password hashing.** Passwords are stored with PHP `password_hash()` (bcrypt) and checked with `password_verify()`, never in plain text
- **SQL injection protection.** Every database query uses PDO prepared statements with bound parameters
- **XSS protection.** Data shown on the page is escaped with `htmlspecialchars()`
- **Access control.** Management pages check the session and the user's role before allowing changes

## Running it locally

You need Docker Desktop.

```bash
docker compose up -d
```

Then open http://localhost:8080. The database is created automatically from `websites/mysql-init/init.sql`.

The database username and password in `docker-compose.yml` and `websites/default/public/helpers/database_login.php` are throwaway values for the local Docker setup only. In a real deployment they would come from environment variables or a secrets manager.

## Tech

PHP 8, MariaDB/MySQL, PDO, nginx, Docker Compose, HTML, CSS
