CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (sku, name, price, quantity) VALUES
('TS-LAPTOP-01', 'TechStore Developer Laptop', 1299.00, 12),
('TS-MONITOR-01', 'TechStore 27-inch Monitor', 329.00, 25),
('TS-WARRANTY-01', 'Three-Year Service Warranty', 0.00, 999)
ON DUPLICATE KEY UPDATE name = VALUES(name);
