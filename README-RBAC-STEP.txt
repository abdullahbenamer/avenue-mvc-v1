ROLE-BASED ACCESS CONTROL (RBAC) - STEP 1

This package adds the reusable role authorization guard and a temporary
ADMIN-only route to test it.

It uses the existing schema:
- users.role_id
- roles.role_id
- roles.role_code

It does not change the database.

FILES TO REPLACE:
- mvc-migration/app/Core/Auth.php
- mvc-migration/app/Controllers/HomeController.php
- mvc-migration/routes/web.php

FILE TO ADD:
- mvc-migration/app/Views/home/admin-access-test.php

INSTALL:
1. Back up the current mvc-migration folder.
2. Extract this ZIP into D:\xampp\htdocs\avenue-mvc-v1\ and merge folders.
3. Replace only the three files listed above; add the new view.
4. Do not replace other MVC Core, database, login, or model files.

TEST:
A. Sign in as the Main Admin account.
B. Open:
   http://localhost/avenue-mvc-v1/mvc-migration/public/admin-access-test
   Expected: "Administrator access verified".
C. For a meaningful denial test, create or use a separate active non-admin
   user assigned to one of the existing non-ADMIN roles.
D. Sign in as that user and open the same URL.
   Expected: HTTP 403 - Access Denied.
E. Confirm that the same non-admin user can still open the normal dashboard.

IMPORTANT:
- Do not change your existing role IDs.
- The code checks role_code='ADMIN', not role_id=1.
- This is the authorization foundation only. We have not yet defined the
  complete permission matrix for every module and role.
