CREATE DATABASE IF NOT EXISTS expense_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE expense_tracker;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('income','expense') NOT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    tx_date DATE NOT NULL,
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type_date (type, tx_date)
);

INSERT INTO transactions (type, title, category, amount, tx_date, note) VALUES
('income',  'Monthly Salary', 'Salary', 50000.00, CURDATE(), 'Sample data'),
('expense', 'Groceries',      'Food',    2500.00, CURDATE(), 'Sample data'),
('expense', 'Bus fare',       'Transport', 300.00, CURDATE(), 'Sample data');