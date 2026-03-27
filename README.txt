Student Course Hub - Teaching Edition

This version is the COMMENTED version of the static starter.
It is designed for teaching beginners.

What this project is:
- Plain PHP templates
- Shared header and footer files
- Shared CSS file
- No MVC
- No database logic yet
- No form processing yet

Why this version exists:
- Students can read the comments to understand how each page is built
- Students can later connect these templates to MySQL and PHP
- Students can use the comments as a guide when turning static pages into dynamic pages

Pages included:
- index.php
- programmes.php
- programme-details.php
- modules.php
- staff.php
- interest-form.php
- withdraw-interest.php
- login.php
- register.php
- admin-dashboard.php

Shared files:
- includes/header.php
- includes/footer.php
- assets/css/style.css

Basic setup:
1. Copy the folder into htdocs in XAMPP.
2. Start Apache.
3. Open:
   http://localhost/coursework-static-templates-commented/index.php
4. Read the comments in each file.
5. Replace the sample content with your own coursework content.
6. Later, connect the pages to your database.

Suggested teaching order:
1. Start with includes/header.php and includes/footer.php
2. Open index.php and follow the page structure
3. Review assets/css/style.css to see how the design works
4. Move to the form pages
5. Finally connect the templates to PHP form handling and MySQL
