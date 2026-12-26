-- 1. Insert categories
INSERT INTO category (id, name) VALUES
(1, 'Aromatic'),
(2, 'Indoor Plants'),
(3, 'Fruit Trees'),
(4, 'Succulents'),
(5, 'Ornamental Plants');


-- 2. Insert plants
INSERT INTO plants (id, name, selling_price, stock_level, alert_threshold, category_id)
VALUES
(1, 'Basil', 25.00, 30, 5, 1),
(2, 'Rosemary', 30.00, 20, 5, 1),
(3, 'Mint', 15.00, 4, 5, 1),
(4, 'Lavender', 40.00, 18, 5, 1),
(5, 'Thyme', 20.00, 25, 5, 1),
(6, 'Monstera', 150.00, 12, 3, 2),
(7, 'Ficus', 120.00, 8, 3, 2),
(8, 'Peace Lily', 90.00, 2, 3, 2),
(9, 'Orange Tree', 200.00, 10, 2, 3),
(10, 'Lemon Tree', 180.00, 15, 2, 3),
(11, 'Apple Tree', 220.00, 6, 2, 3),
(12, 'Aloe Vera', 45.00, 35, 5, 4),
(13, 'Echeveria', 35.00, 3, 5, 4),
(14, 'Rose', 55.00, 22, 5, 5),
(15, 'Hibiscus', 65.00, 14, 5, 5),
(16, 'Rosemar', 30.00, 20, 5, 2);


-- 3. Insert customers
INSERT INTO CUSTOMER (id, name, city, phone_number, email_address)
VALUES
(1, 'Sara Amrani', 'Agadir', '0612345678', 'sara@gmail.com'),
(2, 'Youssef Karim', 'Casablanca', '0623456789', 'youssef@gmail.com'),
(3, 'Salma Idrissi', 'Rabat', '0634567890', 'salma@gmail.com'),
(4, 'Omar Alaoui', 'Marrakech', '0645678901', 'omar@gmail.com'),
(5, 'Nour Benali', 'Fes', '0656789012', 'nour@gmail.com'),
(6, 'Adam Tazi', 'Tangier', '0667890123', 'adam@gmail.com'),
(7, 'Lina Saidi', 'Agadir', '0678901234', 'lina@gmail.com'),
(8, 'Mehdi Berrada', 'Rabat', '0689012345', 'mehdi@gmail.com');


-- 4. Insert suppliers
INSERT INTO SUPPLIER (id, name, city, phone)
VALUES
(1, 'Green World', 'Agadir', '0528123456'),
(2, 'Nature Supply', 'Casablanca', '0522234567'),
(3, 'Plant Paradise', 'Rabat', '0537345678'),
(4, 'Eco Garden', 'Marrakech', '0524456789');


-- 5. Insert orders
INSERT INTO orders (id, order_date, status, customer_id)
VALUES
(1, '2026-12-01', 'Completed', 1),
(2, '2026-12-02', 'Pending', 2),
(3, '2026-12-03', 'Completed', 3),
(4, '2026-12-04', 'Processing', 4),
(5, '2026-12-05', 'Completed', 5),
(6, '2026-12-06', 'Pending', 6),
(7, '2026-12-07', 'Completed', 7),
(8, '2026-12-08', 'Processing', 8),
(9, '2026-12-09', 'Completed', 1),
(10, '2026-12-10', 'Pending', 3);


-- 6. Insert plant-supplier relationships
INSERT INTO plant_supplier (supplier_id, plant_id, purchase_price)
VALUES
(1, 1, 12.00),
(1, 2, 15.00),
(1, 3, 7.00),
(1, 12, 20.00),
(2, 4, 22.00),
(2, 5, 10.00),
(2, 6, 90.00),
(2, 9, 130.00),
(3, 7, 75.00),
(3, 8, 55.00),
(3, 10, 115.00),
(3, 14, 30.00),
(4, 11, 145.00),
(4, 13, 18.00),
(4, 15, 38.00),
(4, 6, 95.00);


-- 7. Insert order details
INSERT INTO order_details (order_id, plant_id, quantity, unit_price)
VALUES
(1, 1, 3, 25.00),
(1, 2, 2, 30.00),
(2, 6, 1, 150.00),
(2, 12, 2, 45.00),
(3, 9, 1, 200.00),
(3, 10, 2, 180.00),
(4, 3, 5, 15.00),
(4, 4, 2, 40.00),
(5, 14, 4, 55.00),
(5, 15, 2, 65.00),
(6, 7, 1, 120.00),
(6, 8, 2, 90.00),
(7, 5, 3, 20.00),
(7, 13, 4, 35.00),
(8, 11, 1, 220.00),
(8, 1, 2, 25.00),
(9, 2, 3, 30.00),
(9, 12, 1, 45.00),
(10, 6, 2, 150.00),
(10, 14, 3, 55.00);