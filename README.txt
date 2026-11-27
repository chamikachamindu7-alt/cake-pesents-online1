CAKE PRESENTS - Local setup

REQUIREMENTS
- XAMPP (Apache + PHP + MySQL)
- A modern browser

INSTALLATION
1. Copy the cake_presents folder into your XAMPP htdocs folder.
   Example: C:\xampp\htdocs\cake_presents
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import database.sql using the Import tab.
5. Check includes/db.php. The default XAMPP MySQL username is root and password is blank.
6. Open http://localhost/cake_presents/

FEATURES
- Responsive cake shop homepage
- Product cards loaded from MySQL
- Search, category filter and price sorting
- Shopping cart saved in browser localStorage
- Checkout form and order saving to MySQL
- Server checks product prices from database before saving an order

IMPORTANT BEFORE REAL BUSINESS USE
- Replace the sample WhatsApp number in index.php.
- Replace sample product photos, descriptions and prices with your real products.
- Configure your actual delivery charges and delivery areas.
- Bank transfer is currently a displayed payment option only; add payment verification workflow.
- Online card payment is NOT integrated. Integrate PayHere or another supported gateway using its official server-side documentation and merchant credentials.
- Add an admin login/dashboard, CSRF protection, rate limiting, email notifications, backups and production HTTPS before public launch.
- This starter is for local development and testing, not a fully audited production store.
