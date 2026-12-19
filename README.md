# Lapor Tamu RW (RW 05)
Web-Based Guest Reporting System with WhatsApp Integration, built with **Laravel 11**, **MySQL**, **Bootstrap 5**, **qrcode.js**, and **Fonnte WhatsApp Gateway API**.

## Main Features
- **Closed-Loop Authentication:** Role-Based Access Control (Resident, Admin RW, Security) without public self-registration.
- **Resident Portal:** Submit overnight guest reports with ID card (KTP/Passport) upload, track status, and download QR-coded PDF clearance passes.
- **Admin RW Dashboard:** Monitor active guests and pending queues, inspect ID photos, approve/reject submissions, manage resident accounts, and view WhatsApp logs.
- **Security Gate Terminal:** Search approved guests, verify approval tokens/QR codes on-site, and export logs to PDF/Excel.
- **Automated WhatsApp Alerts:** Instant notifications dispatched via Fonnte REST API.

## Tech Stack & Requirements
- PHP 8.2+ & Composer
- Laravel 11
- MySQL Server (e.g., via XAMPP)
- Bootstrap 5 & qrcode.js

## Local Installation
1. Clone this repository or download it as a ZIP file and extract it.
2. Open a terminal inside the project folder and install dependencies:
   ```bash
   composer install
   ```
3. Copy the environment file and generate the application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Configure your MySQL database credentials and Fonnte API token inside `.env`:
   ```env
   DB_DATABASE=lapor_tamu
   DB_USERNAME=root
   DB_PASSWORD=
   FONNTE_TOKEN=your_fonnte_token_here
   ```
5. Run migrations, seed demo accounts, link public storage, and start the server:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Open `http://127.0.0.1:8000` in your browser.

## Demo Accounts (Password: `password123`)
- **Resident:** `resident@neighborhood.com`
- **Admin RW:** `admin@laportamu.id`
- **Security:** `security@laportamu.id`