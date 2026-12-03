SAVANNA BITES - Restaurant Website (HTML, CSS, JavaScript, PHP, MySQL)

HOW TO RUN
1. Install and open XAMPP. Start Apache and MySQL.
2. Copy this whole folder (restaurant_website) into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin, go to the Import tab, choose
   database/restaurant_db.sql and click Import. This creates restaurant_db,
   the 3 tables and 10 sample menu items.
4. Open http://localhost/restaurant_website/ in Chrome or Firefox.

CHECKING THAT IT WORKS
- Menu page: items come from MySQL; try the search box and category buttons.
- Reservation page: submit the form, then open phpMyAdmin > restaurant_db > reservations.
- Contact page: send a message, then check the messages table.

IF YOUR MYSQL HAS A PASSWORD: edit includes/db_connect.php.

TO MAKE IT YOURS: replace the SVG placeholder pictures in images/ with real
photos (and update the file names in the menu_items table), change the
restaurant name, address and colours in css/style.css.
