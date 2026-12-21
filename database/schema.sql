DROP TABLE IF EXISTS order_details;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS plant_supplier;
DROP TABLE IF EXISTS plants;
DROP TABLE IF EXISTS CUSTOMER;
DROP TABLE IF EXISTS SUPPLIER;
DROP TABLE IF EXISTS category;



CREATE TABLE category (
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(50) NOT NULL
);

CREATE TABLE plants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    stock_level INT NOT NULL,
    alert_threshold INT ,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

CREATE TABLE CUSTOMER (
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(50) NOT NULL,
city VARCHAR(50) DEFAULT 'rabat',
phone_number VARCHAR(20),
email_address VARCHAR(100)
);

CREATE TABLE SUPPLIER(
id INT PRIMARY KEY AUTO_INCREMENT,
NAME VARCHAR(50) NOT NULL,
city VARCHAR(50),
phone VARCHAR(20) NOT NULL
);

CREATE TABLE orders(
id INT PRIMARY KEY AUTO_INCREMENT ,
order_date DATE NOT NULL,
status VARCHAR(50) NOT NULL,
customer_id INT,
FOREIGN KEY (customer_id) REFERENCES CUSTOMER(id)
);

CREATE TABLE plant_supplier (
    supplier_id INT,
    plant_id INT,
    purchase_price DECIMAL(10,2) NOT NULL,

    PRIMARY KEY (supplier_id, plant_id),

    FOREIGN KEY (supplier_id) REFERENCES SUPPLIER(id),
    FOREIGN KEY (plant_id) REFERENCES plants(id)
);
CREATE TABLE order_details (
    order_id INT,
    plant_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, plant_id),                        
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (plant_id) REFERENCES plants(id)
);
