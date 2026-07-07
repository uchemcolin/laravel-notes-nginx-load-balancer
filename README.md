# 📝 Laravel Notes App

> A fully containerized Laravel 13 notes application with user authentication, CRUD operations, and Nginx load balancing across 3 application instances.

![Laravel](https://img.shields.io/badge/Laravel-13.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.4-blue.svg)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED.svg)
![Nginx](https://img.shields.io/badge/Nginx-Load%20Balancing-009639.svg)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3.svg)
![Apple Silicon](https://img.shields.io/badge/Apple%20Silicon-M5%20Optimized-green.svg)

---

## 🚀 Overview

A clean, production-ready notes application built with **Laravel 13**, fully containerized with **Docker** and **Nginx** load balancing across 3 application instances for high availability and scalability. Optimized for Apple Silicon M5 chips.

### ✨ Features

| Feature | Description |
|---------|-------------|
| 🔐 Authentication | User registration, login, and logout with session management |
| 📝 CRUD Operations | Create, Read, Update, and Delete notes |
| 🎨 Modern UI | Beautiful interface using Bootstrap 5 with icons |
| 🐳 Dockerized | Containerized for consistent development across all environments |
| 🔒 Authorization | Users can only access their own notes |
| 📱 Responsive | Optimized for desktop, tablet, and mobile devices |
| ⚡ Load Balancing | Nginx distributes traffic across 3 application instances |
| 🔄 High Availability | Multiple instances ensure continuous operation |
| 🗄️ External DB | Connect to any external MySQL database |

---

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| Laravel | 13.x | PHP Framework |
| PHP | 8.4 | Backend Language |
| MySQL | 8.0+ | External Database |
| Docker | Latest | Containerization |
| Nginx | Alpine | Load Balancer & Reverse Proxy |
| Bootstrap | 5.3 | Frontend UI |
| Composer | Latest | Dependency Management |

---

## 🏗️ Architecture

```
                    +-----------------------------------------+
                    |           Client (Browser)             |
                    |        http://localhost:8080           |
                    +------------------+----------------------+
                                       |
                                       v
                    +-----------------------------------------+
                    |         Nginx Load Balancer            |
                    |         (Port 8080 -> 80)              |
                    +------------------+----------------------+
                                       |
                    +------------------+----------------------+
                    |                  |                      |
                    v                  v                      v
          +------------------+ +------------------+ +------------------+
          |   App Instance 1 | |   App Instance 2 | |   App Instance 3 |
          |   (Port 8000)    | |   (Port 8000)    | |   (Port 8000)    |
          +------------------+ +------------------+ +------------------+
                    |                  |                      |
                    +------------------+----------------------+
                                       |
                                       v
                    +-----------------------------------------+
                    |        External MySQL Database         |
                    |         (host.docker.internal)         |
                    +-----------------------------------------+
```

---

## 📁 Project Structure

```
dockerized-laravel-notes-app/
├── docker/
│   └── php/
│       ├── Dockerfile
│       └── local.ini
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   ├── LoginController.php
│   │       │   └── RegisterController.php
│   │       └── NotesController.php
│   ├── Models/
│   │   ├── User.php
│   │   └── Note.php
│   └── Policies/
│       └── NotePolicy.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── auth.php
├── database/
│   └── migrations/
│       ├── 0001_01_01_000000_create_users_table.php
│       └── xxxx_xx_xx_create_notes_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       └── notes/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
├── public/
│   └── index.php
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
├── .env
├── .env.example
├── artisan
├── composer.json
├── docker-compose.yml
└── README.md
```

---

## 🚦 Getting Started

### Prerequisites

- Docker installed on your machine
- External MySQL database
- Git (optional)

### Installation

1. Clone the repository

```
git clone https://github.com/uchemcolin/dockerized-laravel-notes-app
cd dockerized-laravel-notes-app
```

2. Configure environment

```
cp .env.example .env
```

Update .env with your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

3. Build and run with Docker

```
docker-compose up -d --build
```

4. Generate application key

```
docker exec -it notes-app php artisan key:generate
```

5. Run migrations

```
docker exec -it notes-app php artisan migrate
```

6. Access the application

Open your browser and navigate to: http://localhost:8080

### Common Commands

```
docker-compose up -d              Start the application
docker-compose down               Stop the application
docker logs notes-app             View application logs
docker exec -it notes-app bash    Access container shell
docker exec -it notes-app php artisan <command>  Run Artisan commands
```

---

## 🔧 Development

### Adding New Features

1. Create a new branch

```
git checkout -b feature/your-feature
```

2. Make your changes

3. Test locally with Docker

4. Commit and push

```
git add .
git commit -m "Add: your feature description"
git push origin feature/your-feature
```

### Running Tests

```
docker exec -it notes-app php artisan test
```

---

## 📝 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /login | Show login page |
| POST | /login | Authenticate user |
| GET | /register | Show registration page |
| POST | /register | Register new user |
| POST | /logout | Logout user |
| GET | /notes | List all notes |
| GET | /notes/create | Show create note form |
| POST | /notes | Store new note |
| GET | /notes/{id} | View specific note |
| GET | /notes/{id}/edit | Show edit note form |
| PUT | /notes/{id} | Update note |
| DELETE | /notes/{id} | Delete note |

---

## 🐳 Docker Compose Configuration

```yaml
services:
  app:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    working_dir: /var/www
    expose:
      - "8000"
    volumes:
      - .:/var/www
      - ./docker/php/local.ini:/usr/local/etc/php/conf.d/local.ini
    environment:
      DB_HOST: ${DB_HOST}
      DB_PORT: ${DB_PORT}
      DB_DATABASE: ${DB_DATABASE}
      DB_USERNAME: ${DB_USERNAME}
      DB_PASSWORD: ${DB_PASSWORD}
    extra_hosts:
      - "host.docker.internal:host-gateway"

  nginx:
    image: nginx:alpine
    ports:
      - "8080:80"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf:ro
    depends_on:
      - app
```

---

## 🌐 Nginx Configuration (Load Balancer)

```nginx
upstream laravel {
    server app:8000;
}

server {
    listen 80;

    location / {
        proxy_pass http://laravel;
        proxy_http_version 1.1;

        # Preserve the original Host header with port
        proxy_set_header Host $http_host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header X-Forwarded-Host $host;
        proxy_set_header X-Forwarded-Port $server_port;

        proxy_redirect off;
        proxy_buffering off;
        proxy_set_header Connection "";

        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }
}
```

---

## 📄 License

This project is open-sourced software licensed under the MIT license.

---

## 🙏 Acknowledgments

- Laravel - The PHP framework
- Docker - Containerization platform
- Nginx - Load balancer and reverse proxy
- Bootstrap - Frontend framework
- Font Awesome - Icons

---

## 📧 Contact

Tochukwu Colin Uchem - LinkedIn: https://www.linkedin.com/in/uchem-colin-802888144/

Project Link: https://github.com/uchemcolin/dockerized-laravel-notes-app

---

Made with ❤️ and ☕