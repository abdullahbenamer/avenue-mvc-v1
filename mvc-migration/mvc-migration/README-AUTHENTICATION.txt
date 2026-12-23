AUTHENTICATION AND USER MANAGEMENT
===================================

WHAT THIS MODULE ADDS
- Login and logout using PHP sessions.
- Password hashing with password_hash() and password_verify().
- Session ID regeneration after successful login.
- CSRF tokens on all state-changing forms.
- Role-based access checks for ADMIN-only user management.
- User account creation, editing, password changes, avatar upload, activation/deactivation.
- Soft deactivation instead of deleting users, preserving created_by references.
- Roles retained from the project: ADMIN, ACCOUNTANT, USER, MANAGER, INSTRUCTOR.
- English/Arabic login and user screens (labels are bilingual-aware).

INSTALLATION
1. Back up your current mvc-migration folder.
2. Extract this package into the project root, preserving the directory structure.
3. It replaces routes/web.php, public/index.php, and HomeController.php; it adds the other listed files.
4. Keep config/app.php and config/database.php from your existing working MVC Core package.
5. Run database/migrations/001_create_users_table.sql against the training_center database.
6. Create the first administrator from a terminal:
      cd path\to\mvc-migration
      php tools\create_admin.php
   Example XAMPP PHP path:
      C:\xampp\php\php.exe tools\create_admin.php
   Enter username, full name and a password of at least 10 characters.
7. Open:
      http://localhost/avenue-mvc-v1/mvc-migration/public/
   The home page redirects guests to /login.
8. Sign in with the administrator account. User Management appears in the dashboard.

IMPORTANT
- The initial administrator is created only through the CLI script. The script refuses to create another active ADMIN.
- Never run create_admin.php through a browser.
- User records are deactivated, not physically deleted.
- Only ADMIN can access User Management in this first implementation.
- The five agreed roles are available; granular per-permission authorization has not been introduced.
- Avatar uploads accept JPG, PNG and WEBP files up to 2 MB and are stored under public/uploads/avatars.
- The user table intentionally uses the project's established field names:
  user_id, user_name, user_role, user_password, plus full_name, avatar, is_active and timestamps.
- Existing business tables and document templates are not modified.
- Bootstrap 5.3.3 is loaded from jsDelivr in these views.
