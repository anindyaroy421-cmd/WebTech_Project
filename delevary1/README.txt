Delivery Partner module (PHP + MySQL + AJAX, MVC)

Setup (XAMPP, localhost)
1. Extract into C:\xampp\htdocs and keep the folder name delevary1.
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/delevary1/index.php
The database, tables and demo admin (admin / admin123) are created
automatically. If MySQL uses a password, edit Model/Database.php.

Folder structure
  database.sql            tables + demo admin
  auth.php                session, CSRF token, login check, textInput(), e()
  Model/Database.php      MySQLi connection
  Model/Partner.php       insert, duplicate check, list/search, get, update, delete, stats
  Model/Authentication.php  admin login with password_verify()
  View/register.php       delivery partner form (sticky values + PHP errors)
  View/login.php          admin login with "Remember my username" cookie
  View/dashboard.php      protected admin dashboard (cards, table, search)
  View/update.php         edit a partner
  View/header.php, footer.php   shared layout
  Controller/validate.php       server-side validation, then INSERT
  Controller/loginValidation.php, logout.php
  Controller/update.php, delete.php
  Controller/check_phone.php    AJAX JSON: {"exists":true/false}
  Controller/search.php         AJAX JSON: live search results
  Controller/stats.php          JSON API: counts for the dashboard cards
  assets/validation.js    JS validation + XMLHttpRequest (requestJSON)
  assets/delivery.css     styles

Test
- Submit the empty form: JavaScript shows errors. Remove the JS check in
  F12 and submit again: PHP shows the errors beside each field.
- Register a partner, e.g. Rahim, 01712345678, Bike, Dhaka, Full Time, Fresher, Male.
- Type the same phone again and leave the box: AJAX shows "Already registered."
- Open View/dashboard.php without login: it redirects to login.
- Log in as admin / admin123. Cards load from Controller/stats.php (F12 > Network).
- Type in the search box: live matches appear (Controller/search.php JSON).
- Edit and delete a demo partner. Log out; the Back button page is not cached.

Security used
- Prepared statements (no SQL injection), e() / htmlspecialchars (no XSS).
- password_hash / password_verify, session_regenerate_id after login.
- CSRF token on every POST form, POST-only logout/update/delete.
- requireLogin() protects dashboard, edit, delete and the JSON APIs (403).
- HttpOnly + SameSite session cookie; remember cookie stores only the username.
- UNIQUE phone in the database; allowed values checked with in_array().

Customer page (group mate)
  GET  api/partners.php  -> active delivery partners as JSON
  POST api/request.php   -> partner_id, customer_name, customer_phone, pickup, dropoff
                            (returns delivery_id; the customer page must keep it)
  POST api/cancel.php    -> delivery_id, customer_phone
  GET  api/status.php?delivery_id=1&customer_phone=017...
