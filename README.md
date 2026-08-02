# Registration and Login System

A simple PHP + MySQL user authentication system with signup, login, session-based access control, and a protected landing page.

## Overview

This project implements a basic sign-up/login flow:

1. **Signup** – New users register with a name, email, phone number, and password.
2. **Login** – Registered users log in with their email and password.
3. **Protected Page** – After a successful login, the user is redirected to a welcome page that is only accessible with an active session.

## Folder Structure

```
registration_and_login_system/
│
├── signup/
│   ├── signup.php          # Registration form + registration logic
│   └── signup_style.css    # Styling for the signup page
│
├── login_system/
│   ├── login.php           # Login form + authentication logic
│   └── login_style.css     # Styling for the login page
│
└── demo_webpage/
    ├── webpage.php          # Protected landing page (post-login)
    └── webpage_style.css    # Styling for the landing page
```

## Tech Stack

- **Backend:** PHP (procedural, `mysqli` extension)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3
- **Icons:** Font Awesome 6 (via CDN)

## Database Setup

1. Create a database named `signup`.
2. Create a `registration` table with the following structure:

| Column       | Type          | Notes                          |
|--------------|---------------|---------------------------------|
| `id`         | INT, AUTO_INCREMENT, PRIMARY KEY | |
| `username`   | VARCHAR(255)  | Full name of the user          |
| `email`      | VARCHAR(255)  | Must be unique                 |
| `phone`      | VARCHAR(20)   | Contact number                 |
| `createpass` | VARCHAR(255)  | Bcrypt-hashed password         |
| `confirmpass`| VARCHAR(255)  | Bcrypt-hashed confirm password |

> **Important:** The `createpass` and `confirmpass` columns must be at least `VARCHAR(255)` since bcrypt hashes (via `password_hash()`) are 60 characters long. Shorter columns will silently truncate the hash and break login.

Example SQL:

```sql
CREATE DATABASE signup;

USE signup;

CREATE TABLE registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    createpass VARCHAR(255) NOT NULL,
    confirmpass VARCHAR(255) NOT NULL
);
```

## Configuration

Each PHP file connects to the database using:

```php
$connection = mysqli_connect('localhost', 'root', '', 'signup');
```

Update the host, username, and password to match your local MySQL setup (e.g., XAMPP, WAMP, or a live server) in:
- `signup.php`
- `login.php`

## How It Works

### Signup (`signup.php`)
- Collects `username`, `email`, `phone`, `password`, and `confirm_password`.
- Escapes all inputs with `mysqli_real_escape_string()` before querying.
- Checks whether the email already exists in the `registration` table.
- Verifies that `password` and `confirm_password` match.
- Hashes the password with `password_hash()` (bcrypt) before storing it.
- Inserts the new user record into the database.

### Login (`login.php`)
- Collects `email` and `password`.
- Escapes the email input before querying the database.
- Looks up the user by email.
- Verifies the submitted password against the stored hash using `password_verify()`.
- On success: stores the username in `$_SESSION['username']` and redirects to `demo_webpage/webpage.php`.
- On failure: shows an alert for either "Password incorrect" or "Invalid email".

### Protected Page (`webpage.php`)
- Starts the session and checks for `$_SESSION['username']`.
- If no session is found, alerts the user and redirects back to the login page.
- Displays a personalized welcome message using the session username.
- Includes a logout button (form submission with `name="logout"`).

## Running the Project

1. Place the project folder inside your local server's web root (e.g., `htdocs` for XAMPP).
2. Start Apache and MySQL.
3. Import/create the `signup` database and `registration` table (see SQL above).
4. Visit `signup/signup.php` in your browser to create an account.
5. Visit `login_system/login.php` to log in.
6. On successful login, you'll be redirected to `demo_webpage/webpage.php`.

## Known Issues / Areas for Improvement

- **SQL Injection:** Queries use `mysqli_real_escape_string()` rather than prepared statements. Prepared statements (`mysqli_prepare` / `mysqli_stmt_bind_param`) are recommended for stronger protection.
- **Logout logic:** `webpage.php` currently calls `session_destroy()` unconditionally on every page load, rather than only when the logout button is clicked. This means the session is destroyed immediately after the page renders once, which should be fixed to check `isset($_POST['logout'])` before destroying the session.
- **Google/Facebook login buttons:** Present in the UI but not yet functional (no OAuth integration).
- **Client-side redirects:** Some redirects use JavaScript (`window.location.href`) instead of PHP's `header("Location: ...")`, which requires no HTML output before the redirect but is more reliable and doesn't depend on JavaScript being enabled.
- **No password strength validation** is currently enforced on signup.
- **No CSRF protection** on the login/signup forms.

