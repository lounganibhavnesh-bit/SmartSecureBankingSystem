-- ========================================================
-- SMART SECURE BANKING MANAGEMENT SYSTEM
-- COMPLETE DATABASE SCRIPT (MYSQL)
-- ========================================================

DROP DATABASE IF EXISTS SmartBankingDB;
CREATE DATABASE SmartBankingDB;
USE SmartBankingDB;

CREATE TABLE Admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(15) NOT NULL UNIQUE,
    national_id VARCHAR(20) NOT NULL UNIQUE,
    address TEXT NOT NULL,
    date_of_birth DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    account_number VARCHAR(20) NOT NULL UNIQUE,
    account_type ENUM('Savings', 'Current') NOT NULL,
    balance DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    status ENUM('Active', 'Suspended', 'Closed') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id) ON DELETE RESTRICT,
    CONSTRAINT chk_balance CHECK (balance >= 0.00)
);

CREATE TABLE Transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    transaction_type ENUM('Deposit', 'Withdrawal', 'Transfer_Sent', 'Transfer_Received') NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    related_account_number VARCHAR(20) DEFAULT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES Accounts(account_id) ON DELETE CASCADE,
    CONSTRAINT chk_amount CHECK (amount > 0.00)
);

CREATE TABLE Loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    loan_type VARCHAR(50) NOT NULL,
    loan_amount DECIMAL(15, 2) NOT NULL,
    remaining_balance DECIMAL(15, 2) NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected', 'Paid') DEFAULT 'Pending',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id) ON DELETE RESTRICT,
    CONSTRAINT chk_loan_amount CHECK (loan_amount > 0.00)
);

CREATE TABLE ATM_Cards (
    card_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    card_number VARCHAR(16) NOT NULL UNIQUE,
    expiry_date DATE NOT NULL,
    pin_hash VARCHAR(255) NOT NULL,
    status ENUM('Active', 'Blocked', 'Expired') DEFAULT 'Active',
    FOREIGN KEY (account_id) REFERENCES Accounts(account_id) ON DELETE CASCADE
);

INSERT INTO Admins (username, password_hash, full_name, email) VALUES
('admin_sarah', 'e10adc3949ba59abbe56e057f20f883e', 'Sarah Jenkins', 'sarah.j@smartbank.com'),
('admin_alex', 'c33367701511b4f6020ec61ded352059', 'Alex Rodriguez', 'alex.r@smartbank.com');

INSERT INTO Customers (first_name, last_name, email, phone_number, national_id, address, date_of_birth) VALUES
('John', 'Doe', 'john.doe@email.com', '+1234567890', '98765-AAAA', '123 Main St, New York', '1990-05-15'),
('Jane', 'Smith', 'jane.smith@email.com', '+1987654321', '98765-BBBB', '456 Oak Ave, California', '1985-11-22'),
('Michael', 'Brown', 'mike.b@email.com', '+1555019922', '98765-CCCC', '789 Pine Rd, Texas', '1993-02-08');

INSERT INTO Accounts (customer_id, account_number, account_type, balance) VALUES
(1, 'ACC10012026', 'Savings', 5000.00),
(1, 'ACC10012027', 'Current', 1200.50),
(2, 'ACC20022026', 'Savings', 25000.00),
(3, 'ACC30032026', 'Current', 350.00);

INSERT INTO Transactions (account_id, transaction_type, amount) VALUES
(1, 'Deposit', 5000.00),
(2, 'Deposit', 1200.50),
(3, 'Deposit', 25000.00),
(4, 'Deposit', 500.00),
(4, 'Withdrawal', 150.00);

INSERT INTO Loans (customer_id, loan_type, loan_amount, remaining_balance, status) VALUES
(1, 'Auto Loan', 15000.00, 12500.00, 'Approved'),
(2, 'Home Loan', 250000.00, 250000.00, 'Pending');

INSERT INTO ATM_Cards (account_id, card_number, expiry_date, pin_hash) VALUES
(1, '4321567890123456', '2031-12-31', '81dc9bdb52d04dc20036dbd8313ed055'),
(3, '5432109876543210', '2032-06-30', '674f3c2c1a8a6f904614d3369b5734c4');

-- Demo query A
SELECT 
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    a.account_number,
    a.account_type,
    a.balance,
    a.status AS account_status
FROM Customers c
INNER JOIN Accounts a ON c.customer_id = a.customer_id;

-- Demo query B
UPDATE Customers 
SET phone_number = '+12223334444', address = '999 New Maple Dr, New York' 
WHERE customer_id = 1;

UPDATE Accounts SET balance = balance - 200.00 WHERE account_number = 'ACC10012026';
INSERT INTO Transactions (account_id, transaction_type, amount, related_account_number) 
VALUES (1, 'Transfer_Sent', 200.00, 'ACC30032026');

UPDATE Accounts SET balance = balance + 200.00 WHERE account_number = 'ACC30032026';
INSERT INTO Transactions (account_id, transaction_type, amount, related_account_number) 
VALUES (4, 'Transfer_Received', 200.00, 'ACC10012026');

-- Demo query C
SELECT 
    t.transaction_id,
    t.transaction_type,
    t.amount,
    IFNULL(t.related_account_number, 'Self/Cash') AS counterpart_account,
    DATE_FORMAT(t.transaction_date, '%Y-%m-%d %H:%i:%s') AS date_time
FROM Transactions t
JOIN Accounts a ON t.account_id = a.account_id
WHERE a.account_number = 'ACC10012026'
ORDER BY t.transaction_date DESC;

-- Demo query D
SELECT 
    l.loan_id,
    CONCAT(c.first_name, ' ', c.last_name) AS applicant,
    l.loan_type,
    l.loan_amount,
    l.status
FROM Loans l
JOIN Customers c ON l.customer_id = c.customer_id
WHERE l.status = 'Pending';

-- Demo query E
SELECT 
    CONCAT(c.first_name, ' ', c.last_name) AS cardholder_name,
    a.account_number,
    atm.card_number,
    atm.expiry_date,
    atm.status AS card_status
FROM ATM_Cards atm
JOIN Accounts a ON atm.account_id = a.account_id
JOIN Customers c ON a.customer_id = c.customer_id;
