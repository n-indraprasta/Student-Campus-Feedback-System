# Student Campus Feedback System (SCFS)

A web application that lets students send feedback to the campus and lets admins manage
and reply to it. Students can follow the progress of their feedback and read the admin's replies.

- Frontend: HTML, CSS and JavaScript (no framework)
- Backend: PHP (PDO) with PHP sessions
- Database: MySQL / MariaDB
- Server: XAMPP (Apache + PHP + MySQL)

## 1. Folder structure

```
scfs/
├── scfs-frontend/        Web pages (HTML, CSS, JavaScript)
│   ├── index.html        Login page
│   ├── register.html     Student registration
│   ├── student/          Add feedback, History and progress, Feedback detail
│   ├── admin/            Feedback, Feedback detail, Students, Categories
│   ├── css/
│   └── js/
├── scfs-backend/         PHP backend (JSON API)
│   ├── database.php      Database connection and shared helpers
│   ├── auth/ students/ categories/ feedback/ replies/
│   └── uploads/          Attachments are stored here
├── database/
│   └── scfs_db.sql       Database structure and starting data
└── README.md             This file
```

## 2. Requirements

- XAMPP (a version with PHP 8.x is recommended; tested with PHP 8.3 and MariaDB 10.11)
- A web browser (Chrome, Firefox or Safari)

## 3. Installation

### Step 1. Start the servers
Open the XAMPP Control Panel and start **Apache** and **MySQL**. Both must show as running.

### Step 2. Copy the project into XAMPP
Extract the ZIP and copy the whole `scfs` folder into XAMPP's `htdocs` folder:

- Windows: `C:\xampp\htdocs\scfs`
- macOS: `/Applications/XAMPP/xamppfiles/htdocs/scfs`
- Linux: `/opt/lampp/htdocs/scfs`

`scfs-frontend` and `scfs-backend` must stay **next to each other** inside the `scfs` folder.

### Step 3. Create the database
1. Open `http://localhost/phpmyadmin`.
2. Click the **Import** tab.
3. Click **Choose File** and select `scfs/database/scfs_db.sql`.
4. Click **Import** at the bottom of the page.

The script creates the database `scfs_db` with five tables (`admins`, `students`,
`categories`, `feedback`, `replies`), one admin account and three sample categories.

The backend connects with these settings (file `scfs-backend/database.php`), which match the
XAMPP defaults. Change them only if your MySQL is configured differently:

| Setting | Value |
|---|---|
| Host | 127.0.0.1 |
| Database | scfs_db |
| User | root |
| Password | (empty) |

### Step 4. Allow attachments to be saved (macOS and Linux only)
The web server must be allowed to write to the `uploads` folder. Open a terminal and run:

```
sudo chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/scfs/scfs-backend/uploads
```

(On Linux use `/opt/lampp/htdocs/scfs/scfs-backend/uploads`. On Windows no change is needed.)

### Step 5. Open the application
Go to: **http://localhost/scfs/scfs-frontend/**

Open it through this address. Do not open the HTML files by double-clicking them,
because login depends on the web server.

## 4. Accounts

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Student | create one with the **Register** page | your own password (at least 6 characters) |

> **Development account only.** `admin` / `admin123` is for local testing. Change or delete it,
> and set a password for the MySQL root user, before using the system anywhere else.

## 5. How to use

**Student:** Register, log in, choose a category, write the feedback (optionally attach one file
up to 5 MB), then open **History and progress** to see the status and the admin's replies.
Attachments can be downloaded from the feedback detail page.

**Admin:** Log in, open **Feedback** to see all feedback, change its status
(Submitted, In Progress, Resolved), reply, edit or delete it. Use **Categories** and **Students**
to manage categories and student accounts.

Notes:
- The Student ID can have at most 20 characters.
- Deleting a student also deletes that student's feedback and replies. A category that is still
  used by feedback cannot be deleted.
- If the login session expires, the user is sent back to the login page.

## 6. Troubleshooting

| Problem | Cause and fix |
|---|---|
| "The string did not match the expected pattern" or "Unexpected end of JSON input" | The server returned an error page. Usually MySQL is not running, or `scfs_db.sql` was not imported. Start MySQL and import the database again (drop `scfs_db` first if it already exists). |
| "Database connection failed." | MySQL is not running, or the settings in `database.php` do not match your MySQL. |
| "One or more fields exceed the allowed length." | The Student ID is longer than 20 characters. |
| "Could not save uploaded file." | The `uploads` folder is not writable. See Step 4. |
| Page not found (404) | The folder is in the wrong place. The address must match `htdocs/scfs/scfs-frontend`. |
| Apache does not start | Port 80 is used by another program. Stop that program, or change Apache's port in XAMPP and open `http://localhost:<port>/scfs/scfs-frontend/`. |
| Import fails with "table already exists" | The database was already imported. Drop `scfs_db` in phpMyAdmin and import again. |
