CAMPUS EQUIPMENT LIBRARY
PHP + MySQL + XAMPP + Visual Studio Code

1. Put this folder in:
C:\xampp\htdocs\campus_equipment_library\

2. Open XAMPP Control Panel and start:
Apache
MySQL

3. Open:
http://localhost/phpmyadmin

4. Import database.sql. This creates the database and tables.

5. Open the website:
http://localhost/campus_equipment_library/

6. Test workflow:
Register account A -> add equipment -> logout.
Register account B -> browse -> view equipment -> request to borrow.
Login as A -> Requests -> approve.
Login as B -> Requests -> mark borrowed -> later mark returned.

7. Important files:
config.php
register.php
login.php
equipment.php
equipment_view.php
add_equipment.php
my_equipment.php
request_borrow.php
requests.php
request_action.php
style.css
script.js
database.sql

8. Passwords are hashed with PHP password_hash() and checked with password_verify().
Do not insert plain-text passwords manually into the users table.

9. Equipment images are stored in uploads/.

10. Suggested screenshots for the report:
Home
Register
Login
Dashboard
Available Equipment
Search result
Equipment Details
Add Equipment
My Equipment
Borrow Request
Requests
Approved/Borrowed/Returned status
Form error message
Responsive/mobile view

Only claim an accessibility or security feature as Addressed after testing the actual page.
