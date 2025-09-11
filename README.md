# Project Name

Project data todo untuk test seleksi Backend Developer
---

## Fitur Utama
- Create data todo
- Export Excel data todo degan filter
- Get todo List Provide Chart Data dengan filter

---

## Tech Stack
- Laravel framework version 12
- PHP 8.3+ Programming Languange
- MySQL Database
- MinIO Object Storage

---

## Instalasi & Setup

### 1. Instalasi MinIO (Windows)
- Unduh file MinIO untuk Windows dari https://min.io/download#/windows
- Extract file minio.exe ke folder contoh C:\minio.
- Buka Command Prompt atau PowerShell, lalu jalankan :
    -- cd C:\minio
    -- minio.exe server C:\minio\data --console-address ":9001"

### 2. Clone Repository
- git clone https://github.com/ekdiattan/dynamic-talenta-navigator.git
- cd project-name
- composer install
- cp .env.example .env
- php artisan key:generate
- php artisan migrate
- php artisan serve
