# ChatMME

A minimal PHP-based chat and user management system built with **MySQL** and **Bootstrap-friendly CSS**. Ideal for learning how chat sessions, user registration, and profile handling work in a small app environment.

## ⭐ Project Overview

- Full-stack PHP chat application
- User registration, login, email verification, profile view
- Real-time-ish conversation flow with user-specific inbox
- Notification, message status, and friend list structure
- Simple file-based MVC-inspired organization

## 📁 Repository Structure

- `index.php`: Main landing page
- `loginSave.php`, `logout.php`: Login/logout logic
- `chat_form.php`, `notify_form.php`: UI forms and submission targets
- `config/connection.php`: Database connection
- `config/function.php`: Utility functions and common methods
- `users/`: Pages for user dashboard, chat, notifications, uploads, profile
- `bin/`: Authentication endpoints (`login.php`, `register.php`, `verification.php`)
- `css/`: Styling files for UI layouts
- `javaScript/`: Client scripts (`jquery.js`, `sweetalert.js`)
- `Mail/phpmailer/`: PHPMailer classes for email flow

## 🚀 Features

- User sign-up and login
- Email verification (PHPMailer)
- User profile management
- Private conversation (inbox-like message view)
- Notification center
- File upload (via `users/upload_save.php`)
- Online user listing and status tracking
- Simple conversation delete operations

## 🛠 Prerequisites

- PHP 7.4+ (or 8.x)
- MySQL / MariaDB
- Apache (XAMPP/WAMP)
- Composer (optional for dependency management)

## 🧩 Installation

1. Clone repository:
   ```bash
   git clone https://github.com/<your-username>/chatmme.git
   cd chatmme
   ```
2. Copy to web root (for XAMPP): `C:\xampp\htdocs\chatmme`
3. Create DB and import schema:
   - Create database `chatmme` (or your name).
   - Import `database.sql` (you may need to create this from your existing table blueprint):
     - `users`, `message`, `conversation`, `notifications`, etc.
4. Configure `config/connection.php`:
   - DB_HOST, DB_USER, DB_PASS, DB_NAME
5. Verify `config/function.php` has correct path references
6. Start Apache and MySQL from XAMPP
7. Open browser:
   - `http://localhost/chatmme/`

## ✉️ Email Configuration

- `Mail/phpmailer/` contains PHPMailer classes.
- Configure SMTP details in `bin/registerSave.php` or `bin/verification.php` (whichever sends verification email).

## 🧪 Testing

- Register a new user from `register.php`
- Confirm email through verification link
- Login using created user
- Use chat UI, send message, confirm in conversations
- Use notification panel

## 🛡️ Security Notes

- Sanitize user inputs (currently partly in code, more hardening recommended)
- Hash passwords with `password_hash()` (verify if currently used)
- Use prepared statements or ORM to prevent SQL injection
- Enable HTTPS for production

## 📌 Improvements

- Add full real-time support with WebSocket or AJAX polling
- Add password reset flow
- Add user roles and admin panel
- Add REST API and SPAs frontend

## 🤝 Contributing

1. Fork this repo
2. Create branch: `feature/awesome-chat`
3. Commit improvements
4. PR with clear summary and testing steps

## 📜 License

Copyright (c) 2026 Carl James Duallo (GitHub: Laxus-Dreyarr)

Permission is granted, free of charge, to use, copy, and modify this software for personal,
educational, or internal use. Commercial distribution and resale are prohibited without
explicit written permission from the author. Use must retain this notice and attribution.

See `LICENSE` for full terms.

---

`ChatMME` is a learning sample. Use as foundation for secure production-grade messaging with proper architecture references.
