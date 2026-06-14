SMART SECURE BANKING MANAGEMENT SYSTEM
Premium Tailwind + Vanilla JS + PHP + MySQL Project

========================================================
WHAT IS INCLUDED
========================================================
1. index.php
   Single Page Application style frontend using HTML5, Tailwind CSS and Vanilla JavaScript.

2. api.php
   PHP JSON API connected to MySQL with PDO.

3. includes/config.php
   Database connection file. It automatically tries MySQL ports 3306 and 3307.

4. assets/js/app.js
   Modular ES6 JavaScript for UI state, tab switching, validation, fetch submissions,
   password toggle, transfer confirmation flow and rendering.

5. assets/css/theme.css
   Small custom CSS layer for micro interactions, scrollbar, glass panels and form errors.

6. database.sql
   Your SmartBankingDB MySQL schema and mock data.

========================================================
RUNNING IN XAMPP
========================================================
1. Extract this ZIP.
2. Copy folder smart_secure_banking_premium into:
   C:\xampp\htdocs\

3. Start Apache and MySQL from XAMPP Control Panel.

4. Open phpMyAdmin:
   http://localhost/phpmyadmin

5. Import database.sql.
   This creates SmartBankingDB and all required tables:
   Admins, Customers, Accounts, Transactions, Loans, ATM_Cards.

6. Open:
   http://localhost/smart_secure_banking_premium/

========================================================
LOGIN
========================================================
Username: admin_sarah
Password: 123456

The Admins table stores MD5 hashes in your current SQL, so the PHP login checks md5(password).

========================================================
UI TO DATABASE MAPPING
========================================================
Admins:
- Login and session management.

Customers:
- Customer Management Table.
- New Customer modal.
- Edit contact details flow matching QUERY B.

Accounts:
- Account Summary cards from Customers + Accounts JOIN matching QUERY A.
- Account dropdowns for deposit, withdrawal, transfer and statements.

Transactions:
- Deposit and withdrawal forms.
- 2-step transfer widget.
- Statement and ledger table matching QUERY C.

Loans:
- Pending loan approval panel matching QUERY D.
- Approve and Reject actions update Loans.status.

ATM_Cards:
- ATM Cards Audit Log matching QUERY E.
- Masked card number and colored status badge.

========================================================
IMPORTANT SCHEMA NOTE
========================================================
Your Accounts table has only these statuses:
Active, Suspended, Closed

It does not contain Pending. Therefore the dashboard shows Accounts Pending Approval as 0.
If your teacher requires real account approvals, add Pending to the Accounts.status ENUM.
