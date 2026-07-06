# Employee Attendance Management System

This is a fully functional PHP and MySQL web application designed to track employee attendance, manage leaves, and perform full CRUD operations on employee data. It has been built following secure coding practices and features advanced search and Ajax integrations as per the assignment guidelines.

## Live Server

**Application URL:** https://student.bicnepal.edu.np/~np02cs4a240122/ugesh-fullstack/

## 1. Login Credentials

The database contains sample seed data. You can log in using the following accounts:

**Admin Account:**

- **Email:** `admin@company.com`
- **Password:** `Admin@123`

**Employee Accounts:**

- **Email:** `rahul@gmail.com`
- **Password:** `000000`
- **Email:** `sita@company.com`
- **Password:** `Admin@123`


## 2. Setup Instructions

**For the Remote Server (Already Deployed):**
- The application is already deployed and running on the student server.
- Simply visit the live URL above and use the provided credentials to log in.
- The database has been set up with sample data ready to use.

**For Local Setup:**

1. **Database Configuration:**
   - Create a new MySQL database named `attendance_system`.
   - Import the provided `database.sql` file into this database to create the table structure and insert the sample data.
   - If your local database credentials differ, update the connection settings in `config/db.php`:
     - `DB_USER` (Default: root)
     - `DB_PASS` (Default: 225533)
     - `DB_NAME` (Default: attendance_system)

2. **Local Hosting:**
   - Option A: Upload the entire project directory to your local web server (Apache/Nginx).
   - Option B: Use the built-in PHP server:
     ```bash
     php -S localhost:8080 -t public/
     ```
     Then access the application at `http://localhost:8080`

## 3. List of Features Implemented

- **Full CRUD Functionality:** Admins can Create, Read, Update, and Delete employee records from the Employee Management page.
- **Advanced Search:** Users can filter the employee list using multiple criteria simultaneously (Search by Name/Email, Department Dropdown, and Active/Inactive Status).
- **Ajax Integration:**
  - The **Calendar Page** uses Ajax (`fetch` API) to asynchronously load monthly attendance records and statistics without reloading the page.
  - The **Dashboard** handles real-time check-in and check-out actions asynchronously via Ajax.
- **Template Separation:** Presentation code is strictly separated from the business logic into a `templates/` directory, acting as a lightweight, native PHP template engine.
- **Robust Security:**
  - **SQL Injection Prevention:** 100% of database queries use PDO prepared statements.
  - **XSS Prevention:** All user inputs rendered to the screen are escaped using `htmlspecialchars()`.
  - **CSRF Protection:** Forms include a hidden `csrf_token` to prevent Cross-Site Request Forgery attacks.
- **Timezone Safety:** The application automatically locks PHP and the MySQL connection timezone to ensure accurate attendance logging regardless of the server's physical region.
- **Dynamic UI:** Responsive CSS layout with interactive modals and flash message notifications.

## 4. Known Issues (if any)

- None known. The application works flawlessly in modern browsers.

---

## 5. Deployment Notes

The application has been successfully deployed to the student server with the following configurations:

- **Directory Structure:** The application is deployed in a public_html subdirectory with proper file permissions (755 for directories, 644 for files).
- **Security:** A `.htaccess` file is configured to set appropriate security headers and prevent directory listing.
- **Root Entry Point:** A root `index.php` file automatically redirects authenticated users to the dashboard and unauthenticated users to the login page.
- **All Features:** All CRUD operations, Ajax integrations, search functionality, and security measures are fully operational on the live server.

---

### Folder Structure Overview

- `config/`: Configuration files (e.g., Database connection).
- `public/`: The document root containing the main application logic controllers (e.g., index.php, dashboard.php).
- `templates/`: HTML/PHP view files separated from the core logic.
- `includes/`: Reusable components (header, footer, auth, security functions).
- `database.sql`: The database schema and seed data.
