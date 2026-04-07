# 7X Blog Manager

## What is this?
This is a simple web application to manage blog articles. I built it using **PHP** and **OOP** (Object Oriented Programming). It is my project for the "Back-office simplifié" task.

## Features
- **View Articles:** See all blog posts on the home page and dashboard.
- **Add New:** Create a new article with a title, author, and image.
- **Edit:** Change the text or title of any article.
- **Delete:** Remove an article from the system.

## Tech Stack
- **Backend:** PHP (OOP)
- **Database:** MySQL (using PDO for security)
- **Frontend:** HTML and CSS (Cyberpunk Theme)
- **Security:** Protected against SQL Injection and XSS.

## Project Structure
- `/admin`: Dashboard and management files (Create, Edit, Delete).
- `/classes`: Core PHP files for Database and Article logic.
- `/uploads`: Images for the blog posts.
- `index.php`: The main visitor page.
- `script.sql`: Database setup file.

## How to Install
1. Download the project files.
2. Import `script.sql` into your **phpMyAdmin**.
3. Change database settings in `classes/database.php`.
4. Open the project in your local server (XAMPP or WAMP).

## Author
**SOULAYMAN 7X**