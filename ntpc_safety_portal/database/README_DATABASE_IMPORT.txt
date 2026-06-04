NTPC Online Safety Portal - InfinityFree Database Import

1. Open InfinityFree control panel.
2. Create a MySQL database.
3. Open phpMyAdmin from the InfinityFree database page.
4. Select the created database.
5. Import:
   database/infinityfree_import.sql
6. Edit:
   config/database.php
   Use the DB hostname, database name, username, and password shown in InfinityFree control panel.
7. Upload all project files into htdocs using File Manager or FTP.
8. Open:
   https://your-site.infinityfreeapp.com/setup_check.php
9. Login:
   username: admin
   password: password123

Important:
- Do not use localhost as DB_HOST on InfinityFree.
- Use the MySQL hostname shown by InfinityFree, for example sqlXXX.infinityfree.com.
- If import is interrupted, clear the database tables and import again.
