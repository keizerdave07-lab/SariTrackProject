CREATE DATABASE IF NOT EXISTS saritrack CHARACTER SET utf8mb4;
USE saritrack;
CREATE TABLE users(user_id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL,username VARCHAR(40) UNIQUE NOT NULL,role ENUM('owner','helper') NOT NULL,password VARCHAR(255) NOT NULL);
CREATE TABLE products(product_id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,category VARCHAR(50) DEFAULT 'Others',price DECIMAL(10,2) NOT NULL,cost DECIMAL(10,2) NOT NULL DEFAULT 0,stock INT NOT NULL DEFAULT 0,reorder_level INT NOT NULL DEFAULT 5,expiry_date DATE NULL);
CREATE TABLE customers(customer_id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL,contact VARCHAR(40),address VARCHAR(150));
CREATE TABLE sales(sale_id INT AUTO_INCREMENT PRIMARY KEY,sale_date DATETIME DEFAULT CURRENT_TIMESTAMP,total DECIMAL(10,2) NOT NULL DEFAULT 0,profit DECIMAL(10,2) NOT NULL DEFAULT 0,payment_type ENUM('cash','utang') NOT NULL,user_id INT NOT NULL,customer_id INT NULL,FOREIGN KEY(user_id) REFERENCES users(user_id),FOREIGN KEY(customer_id) REFERENCES customers(customer_id));
CREATE TABLE sale_items(sale_item_id INT AUTO_INCREMENT PRIMARY KEY,sale_id INT NOT NULL,product_id INT NOT NULL,quantity INT NOT NULL,unit_price DECIMAL(10,2) NOT NULL,subtotal DECIMAL(10,2) NOT NULL,FOREIGN KEY(sale_id) REFERENCES sales(sale_id) ON DELETE CASCADE,FOREIGN KEY(product_id) REFERENCES products(product_id));
CREATE TABLE utang(utang_id INT AUTO_INCREMENT PRIMARY KEY,customer_id INT NOT NULL,sale_id INT NOT NULL,amount DECIMAL(10,2) NOT NULL,balance DECIMAL(10,2) NOT NULL,status ENUM('unpaid','paid') DEFAULT 'unpaid',FOREIGN KEY(customer_id) REFERENCES customers(customer_id),FOREIGN KEY(sale_id) REFERENCES sales(sale_id) ON DELETE CASCADE);
CREATE TABLE payments(payment_id INT AUTO_INCREMENT PRIMARY KEY,utang_id INT NOT NULL,amount DECIMAL(10,2) NOT NULL,paid_date DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(utang_id) REFERENCES utang(utang_id));
INSERT INTO products(name,category,price,cost,stock,reorder_level,expiry_date) VALUES
('Lucky Me Pancit Canton','Noodles',16,12,40,10,DATE_ADD(CURDATE(),INTERVAL 200 DAY)),
('Coke Sakto 200ml','Drinks',15,11,6,8,DATE_ADD(CURDATE(),INTERVAL 90 DAY)),
('Eggs (per piece)','Grocery',9,7,30,12,DATE_ADD(CURDATE(),INTERVAL 12 DAY)),
('Safeguard Soap (tingi)','Hygiene',25,19,20,5,DATE_ADD(CURDATE(),INTERVAL 400 DAY));
INSERT INTO customers(name,contact) VALUES('Aling Nena','0917 000 0000');
