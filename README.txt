SECURE LOGIN SYSTEM WITH DASHBOARD
CS 305 / CIT 332: Software Engineering - Task 12, Skeleton Project

Name:       Dejon Cashwaters
Student ID: 901936802


TEST CREDENTIALS
----------------
Username: student
Password: Student123!


HOW TO SET UP AND RUN
---------------------
1. Install XAMPP and start the Apache and MySQL modules.
2. Copy the project files into a folder named login_project inside htdocs:
     Windows: C:\xampp\htdocs\login_project
     Mac:     /Applications/XAMPP/xamppfiles/htdocs/login_project
     Linux:   /opt/lampp/htdocs/login_project
3. Open http://localhost/phpmyadmin, click Import, choose database.sql and
   run it. This creates the user_auth database, the users table and the
   test user.
4. Open http://localhost/login_project/login.php and log in with the test
   credentials above.

The project uses the default XAMPP database login (user "root", no
password). If yours is different, change it in db.php.


FILES
-----
login.php      Login form and credential check
dashboard.php  Welcome page, only available after login
logout.php     Destroys the session and returns to the login page
db.php         Database connection settings
database.sql   Creates the database, table and test user
style.css      Page styling
script.js      "Show password" checkbox
demo.mp4       Short video demo


SECURITY
--------
- Passwords are stored as hashes and checked with password_verify().
- The login query is a MySQLi prepared statement, to stop SQL injection.
- The session ID is regenerated after login.
- The dashboard redirects to the login page if there is no session.


REFLECTION
----------
Nothing in this project was too difficult. The main challenge was figuring
out how to get everything working together properly without bugs, since the
PHP pages, the MySQL database and the sessions all depend on each other. I
learned how a login form sends data to PHP, how PHP checks it against the
database, and how a session keeps the user logged in. I also learned why
passwords should be stored as hashes instead of plain text.
