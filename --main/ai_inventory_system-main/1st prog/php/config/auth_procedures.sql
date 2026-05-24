-- Auth Stored Procedures
-- =====================

DELIMITER $$

-- Stored Procedure: SpGetUserByUsername
-- Purpose: Get user details by username for login verification

DROP PROCEDURE IF EXISTS SpGetUserByUsername$$

CREATE PROCEDURE SpGetUserByUsername(
    IN p_username VARCHAR(255)
)
BEGIN
    SELECT 
        u.users_id,
        u.store_id,
        u.users_role,
        u.users_fname,
        u.users_mname,
        u.users_sname,
        u.users_lname,
        u.barangay_id,
        b.brgy_name,
        m.mun_name,
        p.prov_name,
        c.cre_username,
        c.cre_password
    FROM users u
    INNER JOIN credential c ON u.users_id = c.users_id
    LEFT JOIN barangay b ON u.barangay_id = b.brgy_id
    LEFT JOIN municipality m ON b.mun_id = m.mun_id
    LEFT JOIN province p ON m.prov_id = p.prov_id
    WHERE c.cre_username = p_username;
END$$

-- Stored Procedure: SpCheckUsernameExists
-- Purpose: Check if username already exists

DROP PROCEDURE IF EXISTS SpCheckUsernameExists$$

CREATE PROCEDURE SpCheckUsernameExists(
    IN p_username VARCHAR(255),
    OUT p_exists BOOLEAN
)
BEGIN
    SELECT CASE WHEN COUNT(*) > 0 THEN TRUE ELSE FALSE END 
    INTO p_exists
    FROM credential 
    WHERE cre_username = p_username;
END$$

-- Stored Procedure: SpCreateStore
-- Purpose: Create a new store and return store_id

DROP PROCEDURE IF EXISTS SpCreateStore$$

CREATE PROCEDURE SpCreateStore(
    IN p_store_name VARCHAR(255),
    OUT p_store_id INT
)
BEGIN
    INSERT INTO store (store_name) VALUES (p_store_name);
    SET p_store_id = LAST_INSERT_ID();
END$$

-- Stored Procedure: SpCreateUser
-- Purpose: Create a new user in users table

DROP PROCEDURE IF EXISTS SpCreateUser$$

CREATE PROCEDURE SpCreateUser(
    IN p_store_id INT,
    IN p_barangay_id INT,
    IN p_first_name VARCHAR(255),
    IN p_middle_name VARCHAR(255),
    IN p_suffix_name VARCHAR(255),
    IN p_last_name VARCHAR(255),
    OUT p_user_id INT
)
BEGIN
    INSERT INTO users (store_id, barangay_id, users_fname, users_mname, users_sname, users_lname)
    VALUES (p_store_id, p_barangay_id, p_first_name, p_middle_name, p_suffix_name, p_last_name);
    SET p_user_id = LAST_INSERT_ID();
END$$

-- Stored Procedure: SpCreateCredential
-- Purpose: Create credentials for a user

DROP PROCEDURE IF EXISTS SpCreateCredential$$

CREATE PROCEDURE SpCreateCredential(
    IN p_user_id INT,
    IN p_username VARCHAR(255),
    IN p_password_hash VARCHAR(255),
    OUT p_success BOOLEAN
)
BEGIN
    INSERT INTO credential (users_id, cre_username, cre_password, cre_status)
    VALUES (p_user_id, p_username, p_password_hash, 1);
    SET p_success = TRUE;
END$$

DELIMITER ;
