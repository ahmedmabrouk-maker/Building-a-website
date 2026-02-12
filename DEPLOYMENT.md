# Jobedia - Standalone PHP Website

This project is a standalone job board website built with native PHP, PDO, and a custom MVC architecture. It does **not** depend on WordPress.

## Server Requirements

-   **PHP**: Version 7.4 or higher (8.0+ recommended).
-   **Database**: MySQL 5.7+ or MariaDB 10.3+. (SQLite is supported for development).
-   **Web Server**: Apache (with `mod_rewrite` enabled) or Nginx.
-   **Extensions**: `pdo_mysql`, `mbstring`, `json`.

## Installation & Setup

1.  **Upload Files**: Upload the entire project to your hosting server. Ideally, the `public/` folder should be your web root (e.g., `public_html`).
    *   If you cannot change the web root, upload everything to a folder (e.g., `jobedia/`) and point your domain to `jobedia/public/`.

2.  **Database Configuration**:
    *   Create a MySQL database and user via your hosting control panel (cPanel, etc.).
    *   Edit `config/database.php` with your database credentials:
        ```php
        return [
            'host' => 'localhost',
            'dbname' => 'your_database_name',
            'user' => 'your_database_user',
            'password' => 'your_database_password',
            'charset' => 'utf8mb4'
        ];
        ```

3.  **Run Migrations**:
    *   You need to create the database tables.
    *   **Option A (SSH)**: Run `php migrate.php` from the project root.
    *   **Option B (Browser)**: Create a temporary route or file that calls the migration logic, or manually import the SQL schema found in `src/Schema/`.

4.  **Web Server Configuration**:
    *   **Apache**: A `.htaccess` file is already provided in the `public/` directory to handle URL rewriting. Ensure `AllowOverride All` is set in your Apache config.
    *   **Nginx**: Add the following to your server block:
        ```nginx
        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }
        ```

## Folder Structure

-   `public/`: The web entry point. Contains `index.php`, `.htaccess`, and assets.
-   `src/`: Core application logic.
    -   `Controllers/`: Handles incoming requests.
    -   `Models/`: Database interactions.
    -   `Services/`: Business logic.
    -   `Schema/`: Database table definitions.
    -   `Database.php`: PDO wrapper.
    -   `Router.php`: Handles routing.
-   `templates/`: HTML views.
-   `config/`: Configuration files.

## Manual Actions Required

-   **Email Setup**: The `AuthService` currently uses basic PHP logic. You may need to configure an SMTP service (like PHPMailer) in `src/Services/AuthService.php` for reliable email delivery on production servers.
-   **Cron Jobs**: If you need scheduled tasks (like archiving old jobs), set up a cron job to call a script that invokes `JobService`.

## Support

For any server-side issues, check the `error_log` file or enable display errors in `public/index.php` temporarily for debugging.
