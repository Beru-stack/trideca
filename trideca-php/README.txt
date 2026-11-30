Trideca — the working system, PHP and MySQL, the ereteti way
================================================================

What this is
------------
The same Trideca site as the static Week 7 version, but now it works:
products, sales and shops are kept in a MySQL database called
trideca_web. Add a product, record a sale, restock, register a duka —
it is all saved, and a sale takes the items out of stock.

It does NOT work on GitHub Pages. GitHub Pages has no database.
It runs on your laptop, in XAMPP, at http://localhost/trideca/

How to run it on your laptop
-----------------------------
1. Copy this whole folder, trideca-php, into C:\xampp\htdocs\
   and rename it to trideca, so the folder is C:\xampp\htdocs\trideca
2. Open the XAMPP Control Panel. Start Apache, then start MySQL.
   Leave both running while you use the site.
3. Import trideca.sql into MySQL. This makes the database
   trideca_web, with 4 tables and the starting data.
   In phpMyAdmin: Import, Choose File, trideca.sql, Import.
   If you already imported an older trideca.sql, import this one
   again. It deletes trideca_web and builds it afresh, so any
   products, sales or dukas you added since the first import
   will be lost. That is the price of adding the account table.
4. Open http://localhost/trideca/index.php in your browser.
   You will be sent to the login page first.
5. First check http://localhost/trideca/test.php — it should say
   PHP works, and show the PHP version.

Log in
------
1. Open http://localhost/trideca/register.php and register a
   duka. Give a shop name, owner name, phone number, location,
   and a password of at least 6 characters, twice.
2. You are sent to the login page. Log in with the phone number
   and the password you registered with.
3. After you log in you can see the home page, the products
   and the orders. Without logging in you cannot see them —
   opening index.php, products.php or orders.php sends you
   back to the login page. About, Contact and Register stay
   public, so a new person can read about Trideca and register.
4. To log out, use the Log out link in the nav. The header
   shows "Logged in as" your shop name while you are logged in.
5. The seed shop, Mama Njeri Duka, has no password, so it
   cannot log in. Register a new duka to test logging in.
6. Passwords are stored hashed, never as plain text.

WARNING: phpMyAdmin crashes MySQL on this laptop, so do not open
phpMyAdmin. Import the database from the command line instead:
1. Open the XAMPP Shell, or a Command Prompt, in the trideca folder.
2. Run: mysql -u root < trideca.sql
3. There is no password for root in XAMPP, so it should just run.
   If it asks for one, press Enter.

What is inside
--------------
index.php          Home page. Dashboard: total products, low stock
                   count, total sales, and sales today.
products.php       Products from the database, with price, stock and
                   Low stock. Add a product, restock a product,
                   delete a product that has no sales.
orders.php         Sales from the database, newest first, by day.
                   Record a sale: choose a product, quantity, date.
                   A sale is refused if the quantity is more than
                   the stock, and the stock goes down by that amount.
register.php       Register a duka, with a password. The dukas
                   already registered are listed under the form.
login.php          Log in with a phone number and password.
logout.php         Logs out and sends you to the login page.
about.php          About Trideca, same text as the static site.
contact.php        Contact details. The form is not saved yet.
process-product.php  Saves a new product.
process-restock.php  Adds stock to a product.
process-sale.php     Records a sale and takes the stock down.
process-register.php Saves a new duka and its login account.
process-login.php    Checks the phone and password, then starts
                   a session and sends you to the home page.
delete-product.php   Deletes a product, only if it has no sales.
test.php           Checks that PHP is running.
includes/db.php    Connects to the database, once, for every page.
includes/auth.php  Only a logged-in shop owner may see the
                   home page, products and orders. It starts the
                   session and sends anyone else to login.php.
includes/header.php  Shared header and nav for every page.
includes/aside.php   Shared opening hours and helpline.
includes/footer.php  Shared footer for every page.
css/style.css      The redesigned stylesheet: green gradient
                   header, stat cards, badges, form cards.
js/main.js         A small check on the sale form.
trideca.sql        The database: trideca_web, 4 tables, starting data.

The database
------------
trideca_web
  product  product_id, product_name, price, stock, low_stock
  sale     sale_id, product_id, quantity, total, sale_date
  shop     shop_id, shop_name, owner_name, phone, location
  account  account_id, shop_id, phone, password_hash

Starting data:
  Maize flour 2kg  KES 180  stock 42
  Sugar 1kg        KES 160  stock 35
  Cooking oil 1L   KES 320  stock 18
  Tea leaves 250g  KES 140  stock 9, low stock (warns at 10)
  4 sales, KES 980 in total. 2 of them are today, 2026-11-30,
  so the home page shows KES 680 sold today.
  1 shop: Mama Njeri Duka, Mary Wanjiku, Nairobi.

How it works, in short
----------------------
Every page that needs the database does 1 CONNECT, 2 QUERY,
3 FETCH, 4 SHOW, like ereteti. Every value typed by a visitor
goes into a prepared statement as a value, never as SQL.
A form that changes data is sent by post, never by a link.
After a save, the page goes back with ?saved=1 and a one-line
message. If something is wrong, the page says what, in plain words.
