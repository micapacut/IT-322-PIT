# Freedom Wall (PHP + MySQL + AJAX + DOM)

This is a simple Freedom Wall website built with:
- PHP (backend API)
- MySQL (XAMPP database)
- HTML/CSS/JavaScript (frontend)
- AJAX (`fetch`) and DOM rendering for CRUD operations without page reload

## Features
- Create post (anonymous or named)
- View all posts as a feed
- Update a post
- Delete a post
- No login/session required

## Setup (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP.
2. Open phpMyAdmin and import `database.sql`, or run the SQL manually.
3. Place project folder in:
   - `C:\xampp\htdocs\Freedom_Wall`
4. Open in browser:
   - `http://localhost/Freedom_Wall/`

## Notes
- Database credentials are configured in `api/db.php`.
- Default local XAMPP settings used:
  - host: `localhost`
  - db: `freedom_wall`
  - user: `root`
  - pass: (empty)
