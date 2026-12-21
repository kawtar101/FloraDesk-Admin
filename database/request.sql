

-- 1. List plants with their category, sorted by name
SELECT 
    plants.name AS plant_name,
    category.name AS category_name
FROM plants
INNER JOIN category
    ON plants.category_id = category.id
ORDER BY plants.name ASC;


-- 2. Plants in critical stock
SELECT *
FROM plants
WHERE stock_level <= alert_threshold;


-- 3. Number of plants per category, including empty categories
SELECT
    category.name AS category_name,
    COUNT(plants.id) AS total_plants
FROM category
LEFT JOIN plants
    ON category.id = plants.category_id
GROUP BY category.id, category.name;


-- 4. Stock value by category (selling price * stock)
SELECT
    category.name AS category_name,
    SUM(plants.selling_price * plants.stock_level) AS stock_value
FROM category
INNER JOIN plants
    ON category.id = plants.category_id
GROUP BY category.id, category.name;


-- 5. Plants that have never been ordered
SELECT *
FROM plants
WHERE NOT EXISTS (
    SELECT 1
    FROM order_details
    WHERE order_details.plant_id = plants.id
);


-- 6. Customers who have never ordered
SELECT *
FROM customer
WHERE NOT EXISTS (
    SELECT 1
    FROM orders
    WHERE orders.customer_id = customer.id
);


-- 7. Order details: plants, quantities and subtotals
SELECT
    orders.id AS order_id,
    plants.name AS plant_name,
    order_details.quantity,
    order_details.unit_price,
    (order_details.quantity * order_details.unit_price) AS subtotal
FROM order_details
INNER JOIN plants
    ON order_details.plant_id = plants.id
INNER JOIN orders
    ON order_details.order_id = orders.id;


-- 8. Total for each order
SELECT
    orders.id AS order_id,
    SUM(order_details.quantity * order_details.unit_price) AS order_total
FROM orders
INNER JOIN order_details
    ON orders.id = order_details.order_id
GROUP BY orders.id;


-- 9. Revenue per city (delivered orders only)
SELECT
    customer.city,
    SUM(order_details.quantity * order_details.unit_price) AS revenue
FROM customer
INNER JOIN orders
    ON customer.id = orders.customer_id
INNER JOIN order_details
    ON orders.id = order_details.order_id
WHERE orders.status = 'delivered'
GROUP BY customer.city;


-- 10. Three best-selling plants by quantity
-- Excluding cancelled orders
SELECT
    plants.name AS plant_name,
    SUM(order_details.quantity) AS total_sold
FROM plants
INNER JOIN order_details
    ON plants.id = order_details.plant_id
INNER JOIN orders
    ON order_details.order_id = orders.id
WHERE orders.status != 'cancelled'
GROUP BY plants.id, plants.name
ORDER BY total_sold DESC
LIMIT 3;


-- 11. Cheapest supplier for each plant
SELECT
    plants.name AS plant_name,
    supplier.name AS supplier_name,
    plant_supplier.purchase_price
FROM plant_supplier
INNER JOIN plants
    ON plant_supplier.plant_id = plants.id
INNER JOIN supplier
    ON plant_supplier.supplier_id = supplier.id
WHERE plant_supplier.purchase_price = (
    SELECT MIN(ps.purchase_price)
    FROM plant_supplier ps
    WHERE ps.plant_id = plant_supplier.plant_id
);


-- 12. Margin for each plant
-- Selling price minus lowest purchase price
SELECT
    plants.name AS plant_name,
    plants.selling_price,
    MIN(plant_supplier.purchase_price) AS lowest_purchase_price,
    plants.selling_price - MIN(plant_supplier.purchase_price) AS margin
FROM plants
INNER JOIN plant_supplier
    ON plants.id = plant_supplier.plant_id
GROUP BY plants.id, plants.name, plants.selling_price;


-- 13. Customer who spent the most
SELECT
    customer.id,
    customer.name,
    SUM(order_details.quantity * order_details.unit_price) AS total_spent
FROM customer
INNER JOIN orders
    ON customer.id = orders.customer_id
INNER JOIN order_details
    ON orders.id = order_details.order_id
WHERE orders.status != 'cancelled'
GROUP BY customer.id, customer.name
ORDER BY total_spent DESC
LIMIT 1;


-- 14. Create a critical stock VIEW
CREATE VIEW critical_stock AS
SELECT
    id,
    name,
    stock_level,
    alert_threshold,
    category_id
FROM plants
WHERE stock_level <= alert_threshold;

-- Display critical stock view
SELECT *
FROM critical_stock;


-- 15. INSERT, UPDATE and DELETE

-- INSERT: Add a new plant
INSERT INTO plants (
    name,
    selling_price,
    stock_level,
    alert_threshold,
    category_id
)
VALUES (
    'Lavender',
    35.00,
    20,
    5,
    1
);


-- UPDATE: Change a plant's selling price
UPDATE plants
SET selling_price = 40.00
WHERE id = 1;


-- DELETE: Delete a plant
DELETE FROM plants
WHERE id = 999;
