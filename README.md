# swaDisht Food Ordering System

Capstone project by Manjeet Ahuja for Web Design and Development at Conestoga College (Kitchener, ON, CA). It is a PHP and MySQL restaurant ordering site: customers browse menus, place orders, and download a PDF receipt, and an admin panel manages categories, restaurants, dishes, customers, and orders.

Repository: https://github.com/manjeetahuja23/swaDisht-Food-Ordering-System

## Features

What the pages in this repository actually do:

**Customers**

- Register with a username, first name, last name, email, phone, password (at least 6 characters), and delivery address
- Log in and log out
- Browse restaurants (the Menus page) and their dishes
- Add dishes to a session cart, change quantity, and remove items
- Check out with cash on delivery, or with PayPal Sandbox when API keys are configured (see Setup)
- View order history and status: ready to pickup, in process, picked up, or cancelled
- Cancel an order
- Download a PDF e-receipt for an order (Dompdf). The receipt adds 13% tax
- Read the About page

**Admin**

- Sign in at `admin/index.php`, or use the storefront login with the username `admin` (that username is hard-coded to the admin account)
- Dashboard counts of restaurants, dishes, customers, and orders
- Add, list, update, and delete restaurant categories
- Add, list, update, and delete restaurants
- Add, list, update, and delete dishes
- List, update, and delete customers
- List and delete orders, and set an order status (in process, picked up, or cancelled) with a remark
- Log out

Footer images for Mastercard, Maestro, Stripe, and Bitcoin are decorative. Checkout only submits cash on delivery or PayPal.

## Stack

- PHP with MySQLi
- MySQL or MariaDB (the dump was exported from MariaDB 10.4)
- HTML, CSS, and JavaScript
- Bootstrap and jQuery on the storefront
- [Dompdf](https://github.com/dompdf/dompdf) for PDF receipts (`composer.json`, already present under `vendor/`)
- PayPal Sandbox REST API for the optional PayPal checkout
- Admin layout: Ela Admin by Zebra Theme. The credit is in the header comment of `admin/css/style.css` (`Template: Ela Admin`, `Author: Zebra Theme`, `Developer by: Zebra Theme`)

## Screenshots

These files are in `SS/`. They show an earlier Foodmania-branded pass of the same screens. The current storefront header uses `images/logo_Swadisht_landscape.png`.

| Screen | File |
| --- | --- |
| Home | [SS/Screenshot (8).png](SS/Screenshot%20(8).png) |
| Login | [SS/Screenshot (2).png](SS/Screenshot%20(2).png) |
| Registration | [SS/Screenshot (3).png](SS/Screenshot%20(3).png) |
| Dish list and cart | [SS/Screenshot (4).png](SS/Screenshot%20(4).png) |
| Admin dashboard | [SS/Screenshot (5).png](SS/Screenshot%20(5).png) |

## Setup

Requirements: PHP with the `mysqli` extension (and `curl` if you enable PayPal), MySQL or MariaDB, and a web server. Apache via XAMPP is a common local setup. Dompdf is already committed under `vendor/`. If that directory is missing, run `composer install` in the project root.

1. Clone the repository:

```bash
git clone https://github.com/manjeetahuja23/swaDisht-Food-Ordering-System.git
```

2. Put the project folder where your web server can serve it (for example the XAMPP `htdocs` directory).

3. Create the database and import the dump. The app’s default database name is `onlin_rest` (that spelling is what `connection/connect.php` uses). From the project root:

```bash
mysql -u root -p < SQL/online_rest.sql
```

The dump creates `onlin_rest` if your MySQL user is allowed to, then loads the tables. In phpMyAdmin, create a database named `onlin_rest` and import `SQL/online_rest.sql` into it.

4. Database settings. Defaults are localhost, user `root`, an empty password, and database `onlin_rest`, which matches a stock XAMPP MySQL install. To change them, copy the sample and edit it:

```bash
cp connection/config.sample.php connection/config.php
```

`connection/config.php` is gitignored. If that file does not exist, the same values can be set with environment variables `DB_HOST`, `DB_USER`, `DB_PASSWORD`, and `DB_NAME`. The sample file lists each name. Do not commit real passwords.

5. Start Apache and MySQL, then open the folder name you used. After the clone command above that is:

```text
http://localhost/swaDisht-Food-Ordering-System/
```

Admin panel:

```text
http://localhost/swaDisht-Food-Ordering-System/admin/
```

PayPal checkout is optional. Leave the PayPal values blank in `connection/config.php` and use cash on delivery. To turn PayPal on, put your own sandbox REST client id, secret, return URL, and cancel URL in `config.php` (or `PAYPAL_CLIENT_ID`, `PAYPAL_CLIENT_SECRET`, `PAYPAL_RETURN_URL`, `PAYPAL_CANCEL_URL`, and `PAYPAL_API_ENDPOINT`). The sample return URLs point at localhost. No PayPal secret is stored in this repository.

## Demo logins

Both accounts use the password `demo1234`. Passwords are stored as MD5 hashes, which is how `login.php` and `admin/index.php` check them.

| Role | Where to sign in | Username | Password |
| --- | --- | --- | --- |
| Admin | `admin/index.php`, or the storefront login | `admin` | `demo1234` |
| Customer | Storefront login (`login.php`) | `demo` | `demo1234` |

The customer email in the seed data is `demo@example.com`. The storefront login treats the username `admin` as the admin account and every other username as a customer. Re-import `SQL/online_rest.sql` if an older copy of the database is already loaded.

## Author

Manjeet Ahuja

Capstone project, Web Design and Development, Conestoga College (Kitchener, ON, CA).

## License

Portfolio and educational use. The Ela Admin template is credited above and is a third-party admin theme; Dompdf and the other libraries under `vendor/` and `admin/` keep their own licenses.
