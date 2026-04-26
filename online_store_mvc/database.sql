CREATE DATABASE IF NOT EXISTS online_store;
USE online_store;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100),
    email      VARCHAR(100),
    password   VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100),
    description TEXT,
    price       DECIMAL(10,2),
    image       VARCHAR(255)
);

CREATE TABLE orders (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT,
    total_amount      DECIMAL(10,2),
    payment_status    ENUM('pending','paid','failed') DEFAULT 'pending',
    payment_reference VARCHAR(255),
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT,
    product_id INT,
    quantity   INT,
    price      DECIMAL(10,2),
    FOREIGN KEY (order_id)   REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Sample data
INSERT INTO users (name, email, password) VALUES ('Demo User', 'demo@example.com', 'hashed_password');

INSERT INTO products (name, description, price, image) VALUES
('Wireless Headphones', 'High quality sound with noise cancellation.', 1299.00, ''),
('Mechanical Keyboard', 'RGB backlit, tactile switches.', 2499.00, ''),
('USB-C Hub', '7-in-1 multiport adapter.', 899.00, '');
