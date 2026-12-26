# Online Food Ordering System

I built this online food ordering system for my sixth-semester diploma project.

Customers browse dishes, choose portions, add items to a cart and place orders. Administrators manage the menu, prices, coupons and assignments. Delivery staff sign in separately to update their assigned orders.

## Local demo

Use Apache with **mod_rewrite**, PHP 8.3 with **mysqli**, **mysqlnd**, **mbstring** and **OpenSSL**, and MariaDB 10.11. This is an academic demo. Use fictional information and run it on a local machine.

### 1. Prepare a fresh database

Place the project in the web server's `food_ordering` folder. Enable Apache overrides for the included `.htaccess` (FileInfo and Indexes). Keep the server on localhost.

Create an empty database named `online_food`. Import [database/online_food.sql](database/online_food.sql) through your database client or phpMyAdmin using a setup account. Give a separate local application account only SELECT, INSERT, UPDATE and DELETE on this database.

The SQL creates 16 tables. Six contain starter data for menu items, portions, categories, banners, order statuses and store settings. The remaining tables start empty. **Do not import this file over an existing database.**

### 2. Configure the application

Set the variables in [.env.example](.env.example) in both your CLI and web server environments. The file is a reference. PHP reads environment variables with `getenv()` and does not load a file automatically. Keep real values outside the repository and the web root. Restart the web server after changing its environment.

| Variable | Purpose |
| --- | --- |
| `FOOD_DB_USER`, `FOOD_DB_PASSWORD` | Required credentials for the application account |
| `FOOD_DB_HOST`, `FOOD_DB_PORT`, `FOOD_DB_NAME` | Defaults are `127.0.0.1`, `3306` and `online_food` |
| `FOOD_BASE_URL` | Defaults to `http://localhost/food_ordering/`. Set this to the actual installation URL |
| `FOOD_SMTP_USER`, `FOOD_SMTP_PASSWORD`, `FOOD_SMTP_HOST` | Optional mail delivery using STARTTLS on port 587 |
| `FOOD_PAYTM_KEY`, `FOOD_PAYTM_MID`, `FOOD_PAYTM_WEBSITE` | Optional sandbox wallet top-ups only |

### 3. Create local accounts

Run these commands from the project directory in a private terminal.

```sh
php tools/create-account.php admin demo_admin
php tools/create-account.php customer demo_buyer
```

Each command displays a unique generated password once. Save it privately and avoid recording the terminal. The customer uses a reserved example email address and can sign in without sending email. Repeating either command leaves the existing account unchanged.

### 4. Try an order

1. Open [the shop](http://localhost/food_ordering/shop) and sign in with the generated customer account.
2. Add dishes above the minimum order value and choose **Cash on delivery**. Use fictional checkout details.
3. Open the [admin dashboard](http://localhost/food_ordering/admin/login.php) in another browser session. Create a delivery account with a fictional phone number and a unique password, then assign the order.
4. Sign in to the [delivery portal](http://localhost/food_ordering/delivery_boy/login.php) to review the assignment.

## Optional features and limitations

- Public registration and password recovery need SMTP. Password reset links expire after 15 minutes and can be used once. A local demo order does not require mail delivery.
- Wallet payments require a sufficient balance. The checkout does not collect card numbers. The Paytm wallet integration is for sandbox testing only.
- The project also contains ratings, referral logic and an invoice generator. The core local tests do not cover every optional feature.
- Existing installations need a separate migration. Staff password fields must support hashes, old staff accounts need new credentials, customer reset fields must be added, and order defaults must match the new schema. Keep existing data separate from the demo.
- Do not commit exported databases, local configuration or personal data. If you discover a credential in old commits, replace it wherever it was used.
