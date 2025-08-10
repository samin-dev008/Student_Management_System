Student Management System (PHP OOP + JSON + Sessions)

Setup Instructions

1. Extract the project folder into your web server’s document root, example:
   'C:\xampp\htdocs\sms'

2. Start Apache in XAMPP (or your preferred PHP-enabled server).

3. Open your browser and navigate to:
   'http://localhost/sms/login.php'

Default Users (from 'users.json')

Username    Password
admin       admin123
teacher     teach123

Project Structure and Key Files:

1. classes/
   Contains PHP classes implementing core functionality:

   a. FileManager.php
   b. SessionManager.php
   c. User.php
   d. Student.php

2. add.php

3. add_student.php

4. dashboard.php

5. delete.php

6. delete_student.php

7. edit.php

8. edit_student.php

9. login.php

10. logout.php

11. README.txt

12. students.json

13. users.json

14. view_student.php


Usage Notes:

1. 'Student IDs' must be entered manually when adding a new student and must be unique.
2. Attempting to add a student with an existing ID will display an error.
3. Student IDs cannot be changed once set.
4. User authentication protects the dashboard and student management pages—only logged-in users can access them.
5. Sessions are used to maintain login state and protect pages from unauthorized access.


