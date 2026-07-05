USE web_php_final;
INSERT INTO users (name, email, password_hash, role)
VALUES ('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE name=name;

INSERT INTO leads (name, email, phone, status, note)
VALUES ('Anna Nguyen', 'anna@example.com', '0909000001', 'new', 'Quan tâm khóa PHP')
ON DUPLICATE KEY UPDATE name=name;

INSERT INTO orders (order_code, customer_name, customer_email, total_amount, status)
VALUES ('ORD-2026-0001', 'Anna Nguyen', 'anna@example.com', 2500000, 'pending')
ON DUPLICATE KEY UPDATE order_code=order_code;