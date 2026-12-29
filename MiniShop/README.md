# MiniShop
Core PHP (MVC) + MySQL (PDO) + Fetch API. Needs XAMPP with PHP 7.4 or newer.

## Setup (XAMPP, PHP 8)
1. Put the folder in `htdocs`.
2. Start **Apache** and **MySQL**.
3. Open `public/`. The database and tables are created automatically; an older `minishop_db` gets the missing parts added.

Different MySQL login? Create `config/database.local.php`: `<?php return ['user' => 'root', 'pass' => 'your-password'];`

## Pages (`public/index.php?r=...`)
(none) shop · `register` · `subscription` · `seller` · `seller/login` · `delivery` · `delivery/login` · `admin`

Admin login: `ad@gmail.com` / `ad1234` (change it before any real use). One login covers discounts, subscribers, sellers and deliveries.

## Structure
`public/` front controller and assets · `routes/` route table · `app/core` base classes · `app/controllers` · `app/models` (all SQL) · `app/views` · `config/` · `database/`

## JSON API
Replies are `{success, message, data}`. Every POST needs the CSRF token (`X-CSRF-Token` header or `token` field).
Delivery endpoints for the shop page: `api/delivery/partners`, `request`, `cancel`, `status`.
