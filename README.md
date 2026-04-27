# Book Request Management System

**Student Name:** Imran Ullah
**Roll Number:** 22P-9354

**GitHub Repository:** [https://github.com/afridiimran20211/imran_ullah_22p9354](https://github.com/afridiimran20211/imran_ullah_22p9354)

## Project Description
A multi-role Book Request Management System built using PHP (PDO) and MySQL. It integrates with the Google Books API to fetch real book data and provides different panels for three types of users: regular users, admins, and a super admin. 

## Features
- **User Panel:** Search Google Books API, request books, view request status, and cancel pending requests.
- **Admin Panel:** View dashboard statistics, manage incoming book requests (change status), and view all fetched books.
- **Super Admin Panel:** Full control over the system, manage users/admins, reset passwords, and edit/delete any request permanently.
- **Security:** Secure password hashing, role-based access control, and PDO for SQL injection prevention.

## Setup Instructions (XAMPP/WAMP)

1. **Move Project Folder:** 
   Place the project folder (`imran_ullah_22p9354`) into your local server's document root directory:
   - For XAMPP: `C:\xampp\htdocs\`
   - For WAMP: `C:\wamp64\www\`

2. **Database Setup:**
   - Open phpMyAdmin (e.g., `http://localhost/phpmyadmin`).
   - Create a new database named **`book_request_system`**.
   - Select the newly created database, go to the **Import** tab, and import the `database.sql` file provided in this folder.

3. **Database Configuration (If necessary):**
   - The connection details are in `config.php`. It is configured to use `root` as the username with no password (default for local servers). Update this file if your MySQL setup differs.

4. **Run the Project:**
   - Open your web browser and go to: `http://localhost/imran_ullah_22p9354/`
   
5. **Default Super Admin Credentials:**
   - **Username:** `superadmin`
   - **Password:** `superadmin123`
