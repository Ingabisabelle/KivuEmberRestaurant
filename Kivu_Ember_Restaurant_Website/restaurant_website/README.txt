KIVU EMBER — DYNAMIC RESTAURANT WEBSITE
Technologies: HTML5, CSS3, JavaScript, PHP 8+, MySQL

INSTALLATION (XAMPP)
1. Copy the restaurant_website folder into C:\xampp\htdocs\
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/
4. Choose Import, select database/restaurant_db.sql, and import it.
   The script creates restaurant_db, all three required tables and eight sample menu items.
5. Check includes/db_connect.php. Default XAMPP settings are host=localhost,
   database=restaurant_db, username=root, password blank. Change if needed.
6. Open http://localhost/restaurant_website/ in your browser.

PAGES
index.php       Home page and featured menu items from MySQL
menu.php        Menu dynamically retrieved from MySQL; JavaScript search/category filters
about.php       Restaurant history, mission, vision, services and opening hours
reservation.php Validates and stores reservations in the reservations table
contact.php     Validates and stores messages in the messages table

DATABASE
database/restaurant_db.sql

NOTES
- Prepared PDO statements are used for all user-submitted inserts.
- htmlspecialchars() is used when outputting user/database content.
- Client-side validation improves usability; server-side PHP validation is authoritative.
- Sample restaurant details and prices are fictional and can be edited for your project.
- Food images use remote Unsplash image URLs; internet access is needed to load them.
- For a production deployment, use a dedicated database account, HTTPS, CSRF protection,
  spam prevention, server-side reservation availability checks and a proper confirmation
  workflow. A successful submission is a request, not an automatically confirmed booking.
