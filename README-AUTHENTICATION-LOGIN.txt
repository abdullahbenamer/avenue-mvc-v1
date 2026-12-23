AUTHENTICATION LOGIN - INSTALLATION

This package is designed for the EXISTING training_center database schema.
It does not create or alter users or roles tables.

Expected users columns used by login:
user_id, role_id, username, email, password_hash, full_name,
full_name_ar, mobile, avatar, preferred_language, is_active,
last_login_at, created_at, updated_at

Expected roles columns used by login:
role_id, role_code, role_name, role_name_ar, is_active

Role records supplied by the project owner:
1 ADMIN, 2 MANAGER, 3 ACCOUNTANT, 4 USER, 5 INSTRUCTOR

INSTALLATION
1. Back up your current mvc-migration folder.
2. Extract this package into your project root:
   D:\xampp\htdocs\avenue-mvc-v1\
   Allow the contained mvc-migration folder to merge with your existing one.
3. Do not replace config/app.php, config/database.php, Core/Database.php,
   Core/Model.php, Core/Controller.php, Core/Router.php, or Core/App.php.
   This package only supplies the login-related files listed here.
4. Confirm public/assets/images/default-avatar.svg exists.
5. If no active ADMIN user exists, create the first administrator with:
   D:\\xampp\\php\\php.exe D:\\xampp\\htdocs\\avenue-mvc-v1\\mvc-migration\\tools\\create_admin.php
   The script finds the active ADMIN role by role_code; it does not assume role_id=1.
6. Open:
   http://localhost/avenue-mvc-v1/mvc-migration/public/login

LOGIN BEHAVIOR
- Login uses users.username and users.password_hash.
- Only active users with active roles can sign in.
- Role information is loaded from roles through users.role_id.
- last_login_at is updated after successful authentication.
- Session ID is regenerated on successful login.
- Login and logout POST requests use CSRF protection.
- The root page requires authentication.
- Logout is POST-only.
- If avatar is NULL or empty, the bundled default avatar is displayed.

IMPORTANT
This step implements login/logout only. It does not yet implement user creation,
password reset, avatar upload, role permission middleware, or the full admin
user-management interface.
