# Login and Registration System - 2nd Laboratory Examination

**Student:** Matt Senoc

**Figma design:** https://www.figma.com/make/dsmgMBGM8uYBRo7xEpJFn9/Atrium-Sign-In?t=APX8EjC6ZGwwbD83-20&fullscreen=1

**Demo recording:** [demo/recording.mp4](demo/recording.mp4)

## Overview

Atrium is a student account portal that provides a Login page and a Registration page. Both pages are handled by PHP with server-side validation, and user accounts are stored in a MySQL database.

## Features

- Registration page with full name, email address, password, and password confirmation fields
- Login page with email address and password fields
- Navigation links between the Login and Registration pages
- Server-side validation for required fields, name format, email format and length, password length and composition, and password confirmation
- Error banner and a specific error message under each invalid field
- Success messages after registration, after signing in, and after signing out
- Duplicate email detection (case-insensitive)
- Passwords stored as secure hashes using `password_hash()` and checked with `password_verify()`
- Prepared statements (PDO) for every database query
- Session-based sign-in with session ID regeneration, a protected welcome page, and a Sign out link
- Escaped output to prevent HTML injection
- Accessible forms: labels linked to inputs, `aria-invalid` and `aria-describedby` on invalid fields, and alert roles on banners
- Responsive layout for desktop and mobile screens

## Technologies Used

- PHP 8 (sessions, PDO)
- MySQL / MariaDB (through XAMPP)
- HTML5 and CSS3 (no frameworks, no JavaScript)
- Inter font (Google Fonts)
- Figma (UI design)

## How to Run on Windows with XAMPP

1. Place the project folder at `C:\xampp\htdocs\Senoc_Matt_LabExam`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`, select **Import**, choose `database/labexam_db.sql`, and select **Import** (or **Go**). This creates the `labexam_db` database and the `users` table.
4. Copy `includes/config.example.php` to `includes/config.php`. The default values match a standard XAMPP installation (user `root`, empty password). In PowerShell, from the project folder:

   ```powershell
   Copy-Item includes\config.example.php includes\config.php
   ```

5. Open `http://localhost/Senoc_Matt_LabExam/` in a web browser.

## Folder Structure

```text
Senoc_Matt_LabExam/
├── assets/
│   ├── css/
│   │   └── style.css            All styling
│   └── img/
│       └── logo.svg             Logo mark
├── database/
│   └── labexam_db.sql           Database and table creation script
├── demo/
│   └── recording.mp4            Screen recording of the system
├── includes/
│   ├── config.example.php       Database settings template
│   ├── config.php               Local database settings (not committed)
│   ├── db.php                   Shared PDO connection
│   ├── footer.php               Shared page bottom
│   ├── functions.php            Session, helpers, and validators
│   └── header.php               Shared page top and flash messages
├── .gitignore
├── index.php                    Redirects to the Login page
├── login.php                    Login form and logic
├── logout.php                   Ends the session
├── README.md
├── register.php                 Registration form and logic
└── welcome.php                  Protected page shown after login
```
