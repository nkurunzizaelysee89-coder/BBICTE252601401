-- Import this file in phpMyAdmin (Import tab) or run it in the SQL tab.
CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests INT NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Tilapia', 'Main Dishes', 'Whole lake tilapia grilled with garlic and lemon, served with fried plantain and salad.', 8500.00, 'grilled-tilapia.svg'),
('Beef Brochettes', 'Main Dishes', 'Skewered beef marinated overnight, grilled over charcoal, served with chips.', 7000.00, 'beef-brochettes.svg'),
('Isombe with Rice', 'Main Dishes', 'Cassava leaves slow-cooked with eggplant and groundnut paste, served with steamed rice.', 6000.00, 'isombe-rice.svg'),
('Chicken Pilau', 'Main Dishes', 'Spiced rice cooked with tender chicken pieces and served with kachumbari.', 7500.00, 'chicken-pilau.svg'),
('Samosas', 'Starters', 'Three crisp pastries filled with spiced beef or vegetables.', 3000.00, 'samosas.svg'),
('Vegetable Soup', 'Starters', 'A warm soup of carrots, leeks and potatoes finished with fresh herbs.', 3500.00, 'vegetable-soup.svg'),
('Fresh Fruit Salad', 'Desserts', 'Seasonal pineapple, mango, banana and papaya with a squeeze of lime.', 3000.00, 'fruit-salad.svg'),
('Chocolate Cake', 'Desserts', 'A moist chocolate sponge layered with a light cocoa cream.', 4000.00, 'chocolate-cake.svg'),
('Passion Fruit Juice', 'Drinks', 'Freshly pressed passion fruit juice, served chilled.', 2500.00, 'passion-juice.svg'),
('Rwandan Coffee', 'Drinks', 'Locally grown and roasted coffee, served hot with milk or black.', 2000.00, 'rwandan-coffee.svg');
