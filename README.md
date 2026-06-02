# BloodLink (Blood Donor Finder)

A simple PHP + MySQL web app to register blood donors and search for donors by basic criteria.

## Features

- User authentication (sign up / login / logout)
- Donor registration form (stores donor details in MySQL)
- Donor search (find donors by blood group / city)
- Responsive UI using Bootstrap 5 + custom CSS

## Tech Stack

- PHP (server-side)
- MySQL (database)
- XAMPP (Apache + MySQL + PHP for local Windows setup)
- HTML/CSS/JavaScript
- Bootstrap 5 (via CDN)

## Project Structure

- `index.php` — Home page
- `signup.php`, `login.php`, `logout.php` — Auth
- `register.php` — Donor registration
- `search.php` — Donor search
- `process.php`, `fetch_donors.php` — Backend handlers
- `db_connect.php` — DB connection
- `database.sql` — DB schema
- `style.css`, `script.js` — Frontend assets

## Local Setup (Windows + XAMPP)

1. Install XAMPP (Apache, MySQL, PHP).
2. Copy this project folder into:
   - `C:\xampp\htdocs\BloodLink`
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Create the database schema:
   - Open `http://localhost/phpmyadmin`
   - Go to **SQL** tab
   - Paste the contents of `database.sql` and click **Go**
5. Run the app:
   - `http://localhost/BloodLink/index.php`

## Database Notes

The schema creates a database named `blood_donor_db` with two tables: `users` and `donors`.

### MySQL Port

`db_connect.php` is currently configured with:

- host: `127.0.0.1`
- user: `root`
- password: *(empty)*
- database: `blood_donor_db`
- port: `3307`

If your MySQL runs on the default XAMPP port (`3306`), update `$port` in `db_connect.php` accordingly.

## Security Notes (for learning projects)

- Passwords are stored as hashes (`password_hash`).
- For production, add input validation, stricter error handling, and environment-based secrets.

## License

For educational / assignment use.
