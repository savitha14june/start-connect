# Start Connect

A web platform connecting startups, users/investors, and administrators—featuring a startup directory, startup detail views, favoriting, investment workflows, user accounts, and administrative status management.

## Planned / Inferred Features

- **User Authentication & Profiles:** Sign-up/login, session handling, and profile updates.
- **Startups Directory & Details:** Browse startups from the database and view individual startup detail pages.
- **Favorites:** Bookmark/favorite companies for quick access.
- **Investments:** Track, update, submit investments.
- **Admin Controls:** Manage company/startup statuses, investments.
- **Onboarding & Info Pages:** Landing page (`Startseite`), welcome/PDF features, contact page, terms (`AGB`), and accessibility forms (`Barrierefreiheit`). Dashboarrds for different users.

# Start Connect — Architecture, Setup & Database Guide

## 1. Project File Structure

The `start-connect/` directory containing a Git repository.

### Inferred Application Layout

start-connect/
├── .git/                                # Git repository metadata, hooks, objects, and feature branch refs
├── actions/                             # POST action handlers and redirects
│   ├── login.php                        # Authenticates user credentials, regenerates session ID, routes by role
│   ├── logout.php                       # Clears session data/cookie, destroys session, redirects to logout page
│   ├── toggle-favorite.php              # Toggles favorite company for an investor (supports JSON & redirect)
│   ├── update-company-status.php        # Admin endpoint to update company approval/rejection status
│   └── update-investment-status.php     # Admin endpoint to update investment status & send approval email/PDF notice
├── config/
│   └── db.php                           # Creates PDO connection to MySQL/MariaDB (`startupconnect_db`)
├── database/ (or sql/)                  # SQL schema, migrations, triggers, and demo seed scripts
│   ├── startupconnect_db.sql            # Base schema and sample data (`users`, `companies`, `investments`, etc.)
│   ├── add_rejected_status.sql          # Adds `'rejected'` to `companies.status` ENUM
│   ├── contact-message-details.sql      # Adds `first_name`, `last_name`, and `phone` to `contact_messages`
│   ├── startup-bild-uploads.sql         # Creates `company_images` table (`cover`, `logo`, `MEDIUMBLOB`)
│   ├── investment-payment.sql           # Adds payment columns to `investments` + `investment_payment_before_approval` trigger
│   ├── startup-bilder.sql               # Demo SQL setting `cover_path` and `logo_path` on approved startups
│   └── investoren-demo-100.sql          # Demo SQL seeding 100 investor profiles and demo investments
├── includes/                            # Shared session, auth, layout, and helper scripts
│   ├── session.php                      # Session initialization
│   ├── admin-auth.php                   # Admin role/session guard
│   ├── scroll-top.php                   # Scroll-to-top helper included on admin views
│   ├── header.php                       # Shared site navigation header
│   └── footer.html                      # Shared site footer
├── logs/
│   └── app.log                          # Application log file written by `App\Logger`
├── public/                              # Web-accessible pages, endpoints, and front-end assets
│   ├── index.php                        # Default landing / fallback page
│   ├── login.php                        # Login form/page
│   ├── logout.php                       # Logout landing/handler page (`/start-connect/public/logout.php`)
│   ├── admin.php                        # Admin dashboard (stats, companies, users, investments, messages)
│   ├── admin-contact-reply.php          # Admin form & handler to email replies to contact messages
│   ├── admin-approve-payment.php        # Transactional/locked admin approval handler for paid investments
│   ├── company-details.php              # Startup profile page with funding progress & share calculator
│   ├── dashboard-founder.php            # Founder dashboard (owned startups, PDF link, investor list & payment confirm)
│   ├── dashboard-investoren.php         # Investor dashboard (totals, payment PDFs, portfolio filter, favorites, discovery)
│   ├── edit-profile.php                 # Profile editor with CSRF token for founder/investor fields & card info
│   ├── agb.php                          # Terms & conditions page (Allgemeine Geschäftsbedingungen)
│   ├── datenschutz.php                  # Privacy policy page (Datenschutz)
│   ├── funding-status.php               # JSON endpoint polled by `funding-live.js` for live funding figures
│   ├── startup-image.php                # Serves `cover`/`logo` images from `company_images`
│   ├── investment-pdf.php               # Generates/downloads investment or payment PDFs
│   ├── startup-willkommen-pdf.php       # Generates/downloads founder welcome PDF for approved startups
│   ├── investment-payment-confirm.php   # Founder action confirming payment receipt (`payment_received_at`)
│   ├── invest.php                       # Investment inquiry/application page
│   ├── kontakt.php                      # Contact form page
│   ├── startups-entdecken.php           # Startup discovery directory
│   ├── index.css                        # Main stylesheet
│   ├── funding-live.js                  # Polls `./funding-status.php` every 10s to update `[data-funding-id]` cards
│   └── images/
│       └── startups/                    # Startup `.webp`, `.png`, and `.jpg`/`.jpeg` cover and logo files
├── scripts/                             # CLI utilities
│   └── import-startup-bilder.php        # CLI script using PHP GD to import/encode startup images into `company_images`
└── src/                                 # Application classes, repositories, and services
    ├── Logger.php / logger.php          # `App\Logger` class
    ├── repositories/
    │   ├── AdminRepo.php
    │   ├── CompanySignupRepo.php
    │   ├── ContactMessageRepo.php
    │   ├── FavoriteCompanyRepo.php
    │   ├── InvestmentRepo.php
    │   ├── StartupRepo.php
    │   └── UserRepo.php
    └── services/
        ├── AdminService.php
        ├── FavoriteCompanyService.php
        ├── InvestmentPaymentDocument.php
        ├── InvestmentPaymentMailer.php
        ├── InvestmentService.php
        ├── StartConnectMailer.php
        ├── StartupService.php
        └── UserService.php

## 2. How Planning & Implementation Are Structured

### Planning & Feature Breakdown (Git History & Branches)

* **Authentication & Account Flows:** `feature/user-authentication`, `feature/header-session`, `feature/update-profile`
* **Company Discovery & Favorites:** `feature/startups-datenbank`, `feature/startup-details-page`, `feature/favorite-companies`
* **Investments & Admin Moderation:** `feature/investment-status-update`, `feature/cancel-investment`, `feature/admin-company-status`
* **Site Pages & Compliance:** `feature/startseite`, `feature/pdf-und-willkommen`, `feature/kontakt-und-agb`, `feature/formulare-barrierefreiheit`, `feature/agb-hinweis`

### Implementation Pattern

* **Strict Typing & Session Handling:** PHP files use `declare(strict_types=1)` and load session state via `includes/session.php` (or `session_start()` in logout), regenerating session IDs (`session_regenerate_id(true)`) upon successful login and storing `user_id`, `user_name`, and `user_role` (`investor`, `admin`, `founder`) in `$_SESSION`.
* **Role & Method Guards:** Action endpoints verify HTTP `POST` requests and check session roles (`investor` for favoriting; `includes/admin-auth.php` for company and investment status updates), returning JSON when requested via `Accept: application/json` or `XMLHttpRequest` (such as favorite toggling) or redirecting with `302`/`303` status codes.
* **Repository / Service Separation:** Controllers/endpoints instantiate `PDO`, `App\Logger`, a `*Repo` class, and a `*Service` class to separate SQL queries from business logic and logging.
* **Transactional Integrity:** Multi-step writes—such as creating a founder account alongside a company and optional `company_images` rows (`CompanySignupRepo::createFounderAndCompany`) or updating an investment status, recalculating approved sums, and updating `companies.raised_amount` (`InvestmentRepo::updateStatusAndRaisedAmount`)—use explicit `PDO` transactions (`beginTransaction()`, `commit()`, `rollBack()`) and row locks (`FOR UPDATE`) where needed.

---

## 3. How to Download and Run with XAMPP and MySQL

### Step 1: Download & Extract the Project

1. Copy using git clone `start-connect` from github repository.
2. Make the copy into your XAMPP web root (commonly `C:\xampp\htdocs\start-connect` on Windows or `/opt/lampp/htdocs/start-connect` on Linux) so the application is reachable at `http://localhost/start-connect/`.
3. Ensure `logs/app.log` (or the `logs/` directory) is writable by the Apache/PHP process, and check `config/db.php` for the expected database name, host, user, and password.

### Step 2: Start Apache and MySQL in XAMPP

1. Open the **XAMPP Control Panel**.
2. Start **Apache** and **MySQL** (verify both services show as running and note the ports if customized).

### Step 3: Create the MySQL Database & Import Schema

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or connect via the MySQL CLI (`mysql -u root -p`).
2. Create the database referenced in `config/db.php` (using `utf8mb4` character set).
3. Import your SQL schema/seed file if one is included in the repository, or create the tables listed in 'database' folder.

### Step 4: Run & Test the Application

1. Open `http://localhost/start-connect/public/` in your browser (or `http://localhost/start-connect/public/login.php` to sign in).
2. Test role-based flows (`investor`, `founder`, `admin`), check `logs/app.log` if an error occurs, and inspect PHP error logs if `config/db.php` fails to connect.

---

## 4. Database Structure 

The shared repository classes interact with the following tables and columns:

### `users`
* `id` (primary key, referenced as `owner_user_id`, `user_id`, and `investor_user_id`).
* `name`, `email`, `password_hash`, `role` (`investor`, `admin`, `founder`).
* `address`, `telephone`, `profile_bio`.

### `companies`
* `id` (primary key, referenced as `company_id`)
* `owner_user_id` (foreign key / reference to `users.id`)
* `name`, `tagline`, `description`, `category`, `address`, `telephone`, `tax_number`
* `company_valuation`, `funding_goal`, `raised_amount`, `minimum_investment`, `profit_return_pct`
* `iban`, `account_holder`
* `status` (queried/filtered with values such as `pending`, `approved`, `rejected`)
* `created_at`

### `company_images`
* `company_id` (reference to `companies.id`)
* `kind`, `mime_type`, `image_data` (binary image data bound as `PDO::PARAM_LOB`)

### `favorite_companies`
* `user_id` (reference to `users.id`)
* `company_id` (reference to `companies.id`)

### `investments`
* `id` (primary key)
* `company_id` (reference to `companies.id`)
* `investor_user_id` (nullable reference to `users.id`)
* `investor_name`, `investor_email`, `investor_phone`, `investor_address`
* `investment_amount`, `notes`
* `status` (`pending`, `approved`, `rejected`)
* `payment_company`, `payment_company_address`, `payment_iban`, `payment_account_holder`
* `created_at`

### `contact_messages`
* `id` (primary key)
* `user_id` (nullable reference to `users.id`)
* `company_id` (nullable reference to `companies.id`)
* `name`, `first_name`, `last_name`, `phone`, `email`, `subject`, `message`
* `status` (queried for `'open'` in `AdminRepo::countOpenMessages()`)
* `created_at`
