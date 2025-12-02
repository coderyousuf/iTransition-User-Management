README - Task 4 PHP

1) DB:
 - Import init_db.sql to your MySQL server (or run db_init.php once).
 - Adjust config.php DB credentials.

2) Recording the required steps for submission:
 - Register a new user (record).
 - Click confirmation link (confirm.php) to change status to active (record).
 - Login as the user (record).
 - On Admin page: select a non-current user -> Block (record update that user is blocked).
 - Select the current user and then Block -> you should be automatically redirected to login page (record this).
 - Re-register the deleted user (if you deleted someone earlier) to show deleted user can re-register.
 - Show database index:
    - Connect to DB and run: SHOW INDEX FROM users;
    - Or show table structure in MySQL Workbench/phpMyAdmin showing `ux_users_email` unique index.
 - Provide links: repo URL, deployed URL, and attach raw video (no narration).

3) Email confirmation:
 - For testing we show the confirmation link immediately after registration.
 - In production change to use mail() or SMTP.

4) Notes:
 - Emails are stored lowercased; database has a unique index on `email`.
 - Blocked users cannot login.
 - Deleted users are physically deleted.
