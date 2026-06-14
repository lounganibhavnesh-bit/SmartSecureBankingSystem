<?php
require_once __DIR__ . '/includes/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$data = input_data();

try {
    switch ($action) {
        case 'login':
            login($pdo, $data);
            break;
        case 'logout':
            session_destroy();
            json_response(['success' => true, 'message' => 'Logged out successfully.']);
            break;
        case 'me':
            json_response([
                'success' => true,
                'loggedIn' => !empty($_SESSION['admin_id']),
                'admin' => empty($_SESSION['admin_id']) ? null : [
                    'admin_id' => $_SESSION['admin_id'],
                    'full_name' => $_SESSION['admin_name'],
                    'username' => $_SESSION['username'],
                ],
            ]);
            break;
        case 'dashboard':
            require_auth();
            dashboard($pdo);
            break;
        case 'customers':
            require_auth();
            customers($pdo);
            break;
        case 'create_customer':
            require_auth();
            create_customer($pdo, $data);
            break;
        case 'update_customer':
            require_auth();
            update_customer($pdo, $data);
            break;
        case 'accounts':
            require_auth();
            accounts($pdo);
            break;
        case 'create_account':
            require_auth();
            create_account($pdo, $data);
            break;
        case 'statement':
            require_auth();
            statement($pdo, $_GET['account_number'] ?? ($data['account_number'] ?? ''));
            break;
        case 'recent_transactions':
            require_auth();
            recent_transactions($pdo);
            break;
        case 'deposit':
            require_auth();
            deposit($pdo, $data);
            break;
        case 'withdraw':
            require_auth();
            withdraw($pdo, $data);
            break;
        case 'transfer':
            require_auth();
            transfer($pdo, $data);
            break;
        case 'loans':
            require_auth();
            loans($pdo, $_GET['status'] ?? '');
            break;
        case 'update_loan':
            require_auth();
            update_loan($pdo, $data);
            break;
        case 'cards':
            require_auth();
            cards($pdo);
            break;
        case 'update_card':
            require_auth();
            update_card($pdo, $data);
            break;
        default:
            json_response(['success' => false, 'message' => 'Invalid API action.'], 404);
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}

function login(PDO $pdo, array $data): void
{
    $username = clean_string($data['username'] ?? '');
    $password = clean_string($data['password'] ?? '');

    if ($username === '' || $password === '') {
        json_response(['success' => false, 'message' => 'Username and password are required.'], 422);
    }

    $stmt = $pdo->prepare('SELECT admin_id, username, password_hash, full_name FROM Admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if (!$admin || !hash_equals($admin['password_hash'], md5($password))) {
        json_response(['success' => false, 'message' => 'Invalid username or password.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['admin_id'];
    $_SESSION['admin_name'] = $admin['full_name'];
    $_SESSION['username'] = $admin['username'];

    json_response([
        'success' => true,
        'message' => 'Login successful.',
        'admin' => [
            'admin_id' => (int) $admin['admin_id'],
            'username' => $admin['username'],
            'full_name' => $admin['full_name'],
        ],
    ]);
}

function dashboard(PDO $pdo): void
{
    $stats = [
        'totalDeposits' => (float) $pdo->query("SELECT IFNULL(SUM(amount), 0) FROM Transactions WHERE transaction_type = 'Deposit'")->fetchColumn(),
        'activeLoans' => (int) $pdo->query("SELECT COUNT(*) FROM Loans WHERE status = 'Approved'")->fetchColumn(),
        'accountsPendingApproval' => 0,
        'accountsUnderReview' => (int) $pdo->query("SELECT COUNT(*) FROM Accounts WHERE status IN ('Suspended', 'Closed')")->fetchColumn(),
        'blockedCards' => (int) $pdo->query("SELECT COUNT(*) FROM ATM_Cards WHERE status = 'Blocked'")->fetchColumn(),
        'totalCustomers' => (int) $pdo->query('SELECT COUNT(*) FROM Customers')->fetchColumn(),
        'totalAccounts' => (int) $pdo->query('SELECT COUNT(*) FROM Accounts')->fetchColumn(),
    ];

    $payload = [
        'success' => true,
        'stats' => $stats,
        'customers' => fetch_customers($pdo),
        'accounts' => fetch_accounts($pdo),
        'pendingLoans' => fetch_loans($pdo, 'Pending'),
        'cards' => fetch_cards($pdo),
        'recentTransactions' => fetch_recent_transactions($pdo),
    ];

    json_response($payload);
}

function fetch_customers(PDO $pdo): array
{
    return $pdo->query('SELECT customer_id, first_name, last_name, email, phone_number, national_id, address, date_of_birth, created_at FROM Customers ORDER BY customer_id DESC')->fetchAll();
}

function customers(PDO $pdo): void
{
    json_response(['success' => true, 'customers' => fetch_customers($pdo)]);
}

function create_customer(PDO $pdo, array $data): void
{
    $firstName = clean_string($data['first_name'] ?? '');
    $lastName = clean_string($data['last_name'] ?? '');
    $email = clean_string($data['email'] ?? '');
    $phone = clean_string($data['phone_number'] ?? '');
    $nationalId = clean_string($data['national_id'] ?? '');
    $address = clean_string($data['address'] ?? '');
    $dob = clean_string($data['date_of_birth'] ?? '');

    if (!$firstName || !$lastName || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$nationalId || !$address || !$dob) {
        json_response(['success' => false, 'message' => 'Please provide valid customer information.'], 422);
    }

    $stmt = $pdo->prepare('INSERT INTO Customers (first_name, last_name, email, phone_number, national_id, address, date_of_birth) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$firstName, $lastName, $email, $phone, $nationalId, $address, $dob]);

    json_response(['success' => true, 'message' => 'Customer registered successfully.', 'customers' => fetch_customers($pdo)]);
}

function update_customer(PDO $pdo, array $data): void
{
    $id = (int) ($data['customer_id'] ?? 0);
    $email = clean_string($data['email'] ?? '');
    $phone = clean_string($data['phone_number'] ?? '');
    $address = clean_string($data['address'] ?? '');

    if ($id <= 0 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $address === '') {
        json_response(['success' => false, 'message' => 'Valid customer id, email, phone and address are required.'], 422);
    }

    $stmt = $pdo->prepare('UPDATE Customers SET email = ?, phone_number = ?, address = ? WHERE customer_id = ?');
    $stmt->execute([$email, $phone, $address, $id]);

    json_response(['success' => true, 'message' => 'Customer contact details updated.', 'customers' => fetch_customers($pdo)]);
}

function fetch_accounts(PDO $pdo): array
{
    $sql = "SELECT 
                c.customer_id,
                CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                a.account_id,
                a.account_number,
                a.account_type,
                a.balance,
                a.status AS account_status,
                a.created_at
            FROM Customers c
            INNER JOIN Accounts a ON c.customer_id = a.customer_id
            ORDER BY a.account_id DESC";
    return $pdo->query($sql)->fetchAll();
}

function accounts(PDO $pdo): void
{
    json_response(['success' => true, 'accounts' => fetch_accounts($pdo), 'customers' => fetch_customers($pdo)]);
}

function create_account(PDO $pdo, array $data): void
{
    $customerId = (int) ($data['customer_id'] ?? 0);
    $accountNumber = clean_string($data['account_number'] ?? '');
    $accountType = clean_string($data['account_type'] ?? '');
    $balance = isset($data['balance']) && $data['balance'] !== '' ? (float) $data['balance'] : 0.0;

    validate_account_number($accountNumber);
    if ($customerId <= 0 || !in_array($accountType, ['Savings', 'Current'], true) || $balance < 0) {
        json_response(['success' => false, 'message' => 'Invalid account data.'], 422);
    }

    $stmt = $pdo->prepare('INSERT INTO Accounts (customer_id, account_number, account_type, balance, status) VALUES (?, ?, ?, ?, "Active")');
    $stmt->execute([$customerId, $accountNumber, $accountType, $balance]);

    if ($balance > 0) {
        $accountId = (int) $pdo->lastInsertId();
        $txn = $pdo->prepare("INSERT INTO Transactions (account_id, transaction_type, amount) VALUES (?, 'Deposit', ?)");
        $txn->execute([$accountId, $balance]);
    }

    json_response(['success' => true, 'message' => 'Account created successfully.', 'accounts' => fetch_accounts($pdo)]);
}

function statement(PDO $pdo, string $accountNumber): void
{
    $accountNumber = clean_string($accountNumber);
    validate_account_number($accountNumber);

    $stmt = $pdo->prepare("SELECT 
                t.transaction_id,
                t.transaction_type,
                t.amount,
                IFNULL(t.related_account_number, 'Self/Cash') AS counterpart_account,
                DATE_FORMAT(t.transaction_date, '%Y-%m-%d %H:%i:%s') AS date_time
            FROM Transactions t
            JOIN Accounts a ON t.account_id = a.account_id
            WHERE a.account_number = ?
            ORDER BY t.transaction_date DESC, t.transaction_id DESC");
    $stmt->execute([$accountNumber]);

    json_response(['success' => true, 'statement' => $stmt->fetchAll()]);
}

function fetch_recent_transactions(PDO $pdo): array
{
    return $pdo->query("SELECT 
            t.transaction_id,
            a.account_number,
            t.transaction_type,
            t.amount,
            IFNULL(t.related_account_number, 'Self/Cash') AS counterpart_account,
            DATE_FORMAT(t.transaction_date, '%Y-%m-%d %H:%i:%s') AS date_time
        FROM Transactions t
        JOIN Accounts a ON t.account_id = a.account_id
        ORDER BY t.transaction_date DESC, t.transaction_id DESC
        LIMIT 20")->fetchAll();
}

function recent_transactions(PDO $pdo): void
{
    json_response(['success' => true, 'transactions' => fetch_recent_transactions($pdo)]);
}

function deposit(PDO $pdo, array $data): void
{
    $accountNumber = clean_string($data['account_number'] ?? '');
    $amount = positive_money($data['amount'] ?? 0);
    validate_account_number($accountNumber);

    $pdo->beginTransaction();
    $account = lock_account($pdo, $accountNumber);
    assert_account_active($account);

    $stmt = $pdo->prepare('UPDATE Accounts SET balance = balance + ? WHERE account_id = ?');
    $stmt->execute([$amount, $account['account_id']]);

    $txn = $pdo->prepare("INSERT INTO Transactions (account_id, transaction_type, amount) VALUES (?, 'Deposit', ?)");
    $txn->execute([$account['account_id'], $amount]);
    $pdo->commit();

    json_response(['success' => true, 'message' => 'Deposit completed successfully.', 'accounts' => fetch_accounts($pdo)]);
}

function withdraw(PDO $pdo, array $data): void
{
    $accountNumber = clean_string($data['account_number'] ?? '');
    $amount = positive_money($data['amount'] ?? 0);
    validate_account_number($accountNumber);

    $pdo->beginTransaction();
    $account = lock_account($pdo, $accountNumber);
    assert_account_active($account);
    if ((float) $account['balance'] < $amount) {
        $pdo->rollBack();
        json_response(['success' => false, 'message' => 'Insufficient balance for withdrawal.'], 422);
    }

    $stmt = $pdo->prepare('UPDATE Accounts SET balance = balance - ? WHERE account_id = ?');
    $stmt->execute([$amount, $account['account_id']]);

    $txn = $pdo->prepare("INSERT INTO Transactions (account_id, transaction_type, amount) VALUES (?, 'Withdrawal', ?)");
    $txn->execute([$account['account_id'], $amount]);
    $pdo->commit();

    json_response(['success' => true, 'message' => 'Withdrawal completed successfully.', 'accounts' => fetch_accounts($pdo)]);
}

function transfer(PDO $pdo, array $data): void
{
    $source = clean_string($data['source_account'] ?? '');
    $recipient = clean_string($data['recipient_account'] ?? '');
    $amount = positive_money($data['amount'] ?? 0);
    validate_account_number($source);
    validate_account_number($recipient);

    if ($source === $recipient) {
        json_response(['success' => false, 'message' => 'Source and recipient accounts cannot be the same.'], 422);
    }

    $pdo->beginTransaction();
    $from = lock_account($pdo, $source);
    $to = lock_account($pdo, $recipient);
    assert_account_active($from);
    assert_account_active($to);

    if ((float) $from['balance'] < $amount) {
        $pdo->rollBack();
        json_response(['success' => false, 'message' => 'Insufficient balance for transfer.'], 422);
    }

    $debit = $pdo->prepare('UPDATE Accounts SET balance = balance - ? WHERE account_id = ?');
    $debit->execute([$amount, $from['account_id']]);

    $sentTxn = $pdo->prepare("INSERT INTO Transactions (account_id, transaction_type, amount, related_account_number) VALUES (?, 'Transfer_Sent', ?, ?)");
    $sentTxn->execute([$from['account_id'], $amount, $recipient]);

    $credit = $pdo->prepare('UPDATE Accounts SET balance = balance + ? WHERE account_id = ?');
    $credit->execute([$amount, $to['account_id']]);

    $receivedTxn = $pdo->prepare("INSERT INTO Transactions (account_id, transaction_type, amount, related_account_number) VALUES (?, 'Transfer_Received', ?, ?)");
    $receivedTxn->execute([$to['account_id'], $amount, $source]);

    $pdo->commit();
    json_response(['success' => true, 'message' => 'Transfer completed and both ledger entries were created.', 'accounts' => fetch_accounts($pdo)]);
}

function lock_account(PDO $pdo, string $accountNumber): array
{
    $stmt = $pdo->prepare('SELECT account_id, account_number, balance, status FROM Accounts WHERE account_number = ? FOR UPDATE');
    $stmt->execute([$accountNumber]);
    $account = $stmt->fetch();
    if (!$account) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        json_response(['success' => false, 'message' => 'Account not found: ' . $accountNumber], 404);
    }
    return $account;
}

function assert_account_active(array $account): void
{
    if ($account['status'] !== 'Active') {
        global $pdo;
        if ($pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        json_response(['success' => false, 'message' => 'Account ' . $account['account_number'] . ' is not active.'], 422);
    }
}

function fetch_loans(PDO $pdo, string $status = ''): array
{
    $where = '';
    $params = [];
    if ($status !== '') {
        $where = 'WHERE l.status = ?';
        $params[] = $status;
    }
    $stmt = $pdo->prepare("SELECT 
            l.loan_id,
            l.customer_id,
            CONCAT(c.first_name, ' ', c.last_name) AS applicant,
            l.loan_type,
            l.loan_amount,
            l.remaining_balance,
            l.status,
            l.application_date
        FROM Loans l
        JOIN Customers c ON l.customer_id = c.customer_id
        {$where}
        ORDER BY l.loan_id DESC");
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function loans(PDO $pdo, string $status): void
{
    $status = in_array($status, ['Pending', 'Approved', 'Rejected', 'Paid'], true) ? $status : '';
    json_response(['success' => true, 'loans' => fetch_loans($pdo, $status)]);
}

function update_loan(PDO $pdo, array $data): void
{
    $loanId = (int) ($data['loan_id'] ?? 0);
    $status = clean_string($data['status'] ?? '');
    if ($loanId <= 0 || !in_array($status, ['Pending', 'Approved', 'Rejected', 'Paid'], true)) {
        json_response(['success' => false, 'message' => 'Valid loan id and status are required.'], 422);
    }
    $stmt = $pdo->prepare('UPDATE Loans SET status = ? WHERE loan_id = ?');
    $stmt->execute([$status, $loanId]);
    json_response(['success' => true, 'message' => 'Loan status updated.', 'pendingLoans' => fetch_loans($pdo, 'Pending')]);
}

function fetch_cards(PDO $pdo): array
{
    return $pdo->query("SELECT 
            atm.card_id,
            CONCAT(c.first_name, ' ', c.last_name) AS cardholder_name,
            a.account_number,
            CONCAT(REPEAT('•', 12), RIGHT(atm.card_number, 4)) AS masked_card_number,
            atm.expiry_date,
            atm.status AS card_status
        FROM ATM_Cards atm
        JOIN Accounts a ON atm.account_id = a.account_id
        JOIN Customers c ON a.customer_id = c.customer_id
        ORDER BY atm.card_id DESC")->fetchAll();
}

function cards(PDO $pdo): void
{
    json_response(['success' => true, 'cards' => fetch_cards($pdo)]);
}

function update_card(PDO $pdo, array $data): void
{
    $cardId = (int) ($data['card_id'] ?? 0);
    $status = clean_string($data['status'] ?? '');
    if ($cardId <= 0 || !in_array($status, ['Active', 'Blocked', 'Expired'], true)) {
        json_response(['success' => false, 'message' => 'Valid card id and status are required.'], 422);
    }
    $stmt = $pdo->prepare('UPDATE ATM_Cards SET status = ? WHERE card_id = ?');
    $stmt->execute([$status, $cardId]);
    json_response(['success' => true, 'message' => 'Card status updated.', 'cards' => fetch_cards($pdo)]);
}
