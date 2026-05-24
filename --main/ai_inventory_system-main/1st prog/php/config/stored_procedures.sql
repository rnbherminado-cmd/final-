-- Stored Procedure: SpSelectProducts
-- Purpose: Select products, optionally filtered by store_id
-- Parameters: p_store_id (0 = all stores, >0 = specific store)

DELIMITER $$

DROP PROCEDURE IF EXISTS SpSelectProducts$$

CREATE PROCEDURE SpSelectProducts(
    IN p_store_id INT
)
BEGIN
    IF p_store_id = 0 THEN
        SELECT 
            p.product_id,
            p.product_name,
            p.product_quantity,
            p.product_date_added,
            s.store_name
        FROM product p
        LEFT JOIN store s ON p.store_id = s.store_id
        ORDER BY p.product_id DESC;
    ELSE
        SELECT 
            p.product_id,
            p.product_name,
            p.product_quantity,
            p.product_date_added,
            s.store_name
        FROM product p
        LEFT JOIN store s ON p.store_id = s.store_id
        WHERE p.store_id = p_store_id
        ORDER BY p.product_id DESC;
    END IF;
END$$

-- Stored Procedure: SpAddProduct
-- Purpose: Add a new product with auto-generated ID

DROP PROCEDURE IF EXISTS SpAddProduct$$

CREATE PROCEDURE SpAddProduct(
    IN p_store_id INT,
    IN p_product_name VARCHAR(255),
    IN p_product_quantity INT
)
BEGIN
    INSERT INTO product (store_id, product_name, product_quantity, product_date_added)
    VALUES (p_store_id, p_product_name, p_product_quantity, CURDATE());
END$$

-- Stored Procedure: SpUpdateProductStock
-- Purpose: Update product stock (increase or decrease)

DROP PROCEDURE IF EXISTS SpUpdateProductStock$$

CREATE PROCEDURE SpUpdateProductStock(
    IN p_product_id INT,
    IN p_action VARCHAR(10),
    IN p_quantity INT
)
BEGIN
    DECLARE v_current_qty INT;
    DECLARE v_new_qty INT;
    
    SELECT product_quantity INTO v_current_qty FROM product WHERE product_id = p_product_id;
    
    IF p_action = 'increase' THEN
        SET v_new_qty = v_current_qty + p_quantity;
        UPDATE product SET product_quantity = v_new_qty WHERE product_id = p_product_id;
    ELSEIF p_action = 'decrease' THEN
        SET v_new_qty = GREATEST(0, v_current_qty - p_quantity);
        UPDATE product SET product_quantity = v_new_qty WHERE product_id = p_product_id;
    END IF;
END$$

-- Stored Procedure: SpDeleteProduct
-- Purpose: Delete a product by ID

DROP PROCEDURE IF EXISTS SpDeleteProduct$$

CREATE PROCEDURE SpDeleteProduct(
    IN p_product_id INT
)
BEGIN
    DELETE FROM product WHERE product_id = p_product_id;
END$$

DELIMITER ;
