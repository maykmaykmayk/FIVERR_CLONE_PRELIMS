CREATE TABLE fiverr_clone_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255),
    email VARCHAR(255) UNIQUE NOT NULL,
    password TEXT,
    is_client BOOLEAN,
    role VARCHAR(64) DEFAULT 'customer',
    bio_description TEXT,
    display_picture TEXT,
    contact_number VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) UNIQUE NOT NULL
);

CREATE TABLE subcategories (
    subcategory_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    UNIQUE KEY unique_category_subcategory (category_id, name),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE proposals (
    proposal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    description TEXT,
    image TEXT,
    min_price INT,
    max_price INT,
    category_id INT NULL,
    subcategory_id INT NULL,
    view_count INT DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id)
);

CREATE TABLE offers (
    offer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    description TEXT,
    proposal_id INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id),
    FOREIGN KEY (proposal_id) REFERENCES proposals(proposal_id),
    UNIQUE KEY unique_user_proposal_offer (user_id, proposal_id)
);

INSERT INTO fiverr_clone_users (username, email, password, is_client, role, contact_number)
VALUES (
    'admin',
    'admin@example.com',
    '$2y$10$/X14JwcB3qQ3X03RWwrfvukUP3PWGi3oYN6G8EL6GwGwey19vWm1q',
    1,
    'fiverr_administrator',
    '0000000000'
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    is_client = VALUES(is_client),
    role = VALUES(role);

