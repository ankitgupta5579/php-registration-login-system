# PHP Registration and Login System

A basic signup/login project made using PHP and MySQL.

## What it does

- Users can sign up with their name, email, phone number, and password.
- Passwords are stored securely using bcrypt hashing (`password_hash`).
- Users can log in with their email and password.
- After login, they're redirected to a welcome page that only works if they're logged in.
- There's a logout option too.

## Folder Structure

```
signup/            -> signup page (signup.php, signup_style.css)
login_system/       -> login page (login.php, login_style.css)
demo_webpage/       -> page shown after successful login
```

## Tech Used

- PHP (mysqli)
- MySQL
- HTML/CSS
- Font Awesome icons

## Database

Create a database named `signup` and a table called `registration`:

```sql
CREATE TABLE registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    createpass VARCHAR(255),
    confirmpass VARCHAR(255)
);
```

## How to run

1. Put the project folder inside `htdocs` (if using XAMPP).
2. Start Apache and MySQL.
3. Create the database and table as shown above.
4. Open `signup/signup.php` in the browser and create an account.
5. Login using `login_system/login.php`.

## Notes

- This is a learning project, not production-ready.
- Passwords are hashed but the SQL queries could still be made more secure with prepared statements.
