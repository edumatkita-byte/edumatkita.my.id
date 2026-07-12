Rollback plan

If something goes wrong, restore from backups created in C:\backups:

1. Stop Apache and MySQL in XAMPP control panel.
2. Replace project files:
   - Delete or rename C:\xampp\htdocs\materi
   - Copy or extract C:\backups\materi_backup_20260602.zip to C:\xampp\htdocs\materi
3. Restore database:
   - Open a command prompt and run:
     C:\xampp\mysql\bin\mysql -u root materi < C:\backups\materi_db.sql
4. Restore config files if needed: copy from C:\backups\php.ini, httpd.conf, my.ini
5. Start Apache and MySQL.

Notes:
- Keep backups until migration is verified.
- If changes were made to composer.lock, restore the original lock file from the backup ZIP if necessary.
