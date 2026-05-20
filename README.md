#  MANUAL AUTHENTICATION SYSTEM

##  Project: Custom Authentication System

This project focuses on building a complete authentication system manually in Laravel without using Breeze or Jetstream scaffolding.

---

#  Features Implemented

##  Manual Registration
- Custom registration form
- Form validation
- Store users manually in database
- Username support
- Password confirmation

### Example

```php
Hash::make($request->password)
```

---

##  Manual Login
Implemented authentication manually using:

```php
Auth::attempt($credentials)
```

###  Extra Feature
Users can login using:
- Email
OR
- Username

Example:

```text
john@gmail.com
```

or

```text
john123
```

---

##  Password Hashing

Passwords are encrypted before being stored in database.

```php
Hash::make($request->password)
```

---

##  Manual Logout

Logout implemented manually.

```php
Auth::logout();
```

Session invalidation added after logout.

---

##  Session Handling

Implemented:
- Session regeneration after login
- Session invalidation after logout
- CSRF token regeneration

Example:

```php
$request->session()->regenerate();
```

```php
$request->session()->invalidate();
$request->session()->regenerateToken();
```

---

#  Technologies Used

- Laravel
- Blade Templates
- PHP
- MySQL
- Authentication
- Sessions

---

#  What I Learned

- Laravel authentication flow
- Manual authentication system
- `Auth::attempt()`
- Password hashing
- Session handling
- Login with username or email
- Security basics in Laravel

---
#  Project Screenshots

## 🖼 Register Page

![View Register Page](screenshots/register-page.png)

---

## 🖼 Login Page

![View Login Page](screenshots/login-page.png)

---

## 🖼 Dashboard

![View Dashboard](screenshots/dashboard.png)

---

## 🖼 Validation Errors

![View Validation Errors](screenshots/validation-errors.png)

---

#  Installation

Clone the project:

```bash
git clone https://github.com/ngendakuriyoleonce/custom-auth-system.git
```

Go to project folder:

```bash
cd MANAUTH
```

Install dependencies:

```bash
composer install
```

Create `.env` file:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start server:

```bash
php artisan serve
```

---


#  Author
NGENDAKURIYO LEONCE
