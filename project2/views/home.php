<?php
require_once 'models/TransactionsModel.php';
require_once 'controllers/AccountsController.php';
require_once 'models/UserModel.php';

class Home {
    private $db;
    private $accountsController;
    private $userModel;
    private $transactionsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->accountsController = new AccountsController($db);
        $this->userModel = new UserModel($db);
        $this->transactionsModel = new TransactionsModel($db);
    }

    public function renderHomePage() {
        $user_id = $_GET['user_id'] ?? 1;
        $user = $this->userModel->getUserById($user_id);
        $linkedAccounts = $this->accountsController->getLinkedAccounts($user_id);
        $profilePath = $user['profile_picture'] ?: 'assets/default-profile.png';

        echo <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>InstaPay - Dashboard</title>
            <link rel="stylesheet" href="assets/css/style.css">
            <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
        </head>
        <body>
            <div class="container">
                <div class="profile-section">
                    <img src="{$profilePath}" alt="Profile Photo" class="profile-img" />
                    <div>
                        <h2 style="margin:0;">Welcome back, {$user['name']}</h2>
                        <p style="color: var(--text-muted); margin: 0;">User ID: #{$user_id} | IPN: <strong>{$user['IPN']}</strong></p>
                    </div>
                </div>

                <div class="nav-grid">
                    <a href="?route=transitionsPage&user_id={$user_id}" class="btn-primary">✨ Make Transaction</a>
                    <a href="?route=AddFinancialAccount&user_id={$user_id}" class="btn-primary">➕ Link Account</a>
                    <a href="?route=UsersController&action=updateProfile&user_id={$user_id}" class="btn-primary">👤 Update Profile</a>
                    <a href="?route=MakeAComplainView&user_id={$user_id}" class="btn-primary">⚠️ File Complaint</a>
                </div>

                <div style="display: flex; gap: 10px; margin-bottom: 2rem; flex-wrap: wrap;">
                    <a href="?route=SMSNotificationPage&user_id={$user_id}" class="btn-primary" style="background: #4b7bec;">💬 SMS History</a>
                    <a href="?route=EmailNotificationPage&user_id={$user_id}" class="btn-primary" style="background: #4b7bec;">📧 Email History</a>
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="margin:0;">Linked Accounts</h3>
                        <button onclick="toggleTable()" class="btn-primary" style="background: var(--text-muted); font-size: 0.8rem; padding: 0.5rem 1rem;">Toggle View</button>
                    </div>
                    
                    <div id="linkedAccountsTable" style="display: block;">
        HTML;

        if (!empty($linkedAccounts)) {
            echo "
            <div class='table-responsive'>
            <table>
                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Account Number</th>
                        <th>Balance</th>
                        <th>Currency</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";

            foreach ($linkedAccounts as $acc) {
                $statusClass = $acc['is_active'] ? 'status-active' : 'status-inactive';
                $statusText = $acc['is_active'] ? 'Active' : 'Inactive';
                
                echo "<tr>
                    <td><strong>{$acc['institution_name']}</strong></td>
                    <td><code>{$acc['account_number']}</code></td>
                    <td style='font-weight:700; color:var(--primary-color)'>{$acc['balance']}</td>
                    <td>{$acc['currency']}</td>
                    <td><span class='status-badge {$statusClass}'>{$statusText}</span></td>
                    <td>{$acc['institution_type']}</td>
                    <td class='actions'>
                        <a href='?route=home&action=removeAccount&account_id={$acc['account_id']}&user_id={$user_id}' style='color:var(--error)'>Remove</a>";

                if ($acc['is_active']) {
                    echo " | <a href='?route=home&action=disableAccount&account_id={$acc['account_id']}&user_id={$user_id}'>Disable</a>";
                } else {
                    echo " | <a href='?route=home&action=activateAccount&account_id={$acc['account_id']}&user_id={$user_id}'>Activate</a>";
                }

                echo "</td></tr>";
            }

            echo "</tbody></table></div>";

            $getTransactions = $this->transactionsModel->getTransactions($user_id);
            if (!empty($getTransactions)) {
                echo <<<HTML
                <div style="margin-top: 3rem; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin:0;">Recent Transactions</h3>
                    <div style="display: flex; gap: 10px;">
                        <button onclick="toggleFive()" class="btn-primary" style="background: var(--text-muted); font-size: 0.8rem; padding: 0.5rem 1rem;">Show 5/All</button>
                        <a href="?route=home&action=downloadMiniStatement&user_id={$user_id}" target="_blank" class="btn-primary" style="background: var(--success); font-size: 0.8rem; padding: 0.5rem 1rem;">📥 Download CSV</a>
                    </div>
                </div>
                <div class="table-responsive">
                <table id="transactionsTable">
                    <thead><tr>
                HTML;

                foreach ($getTransactions[0] as $key => $value) {
                    echo "<th>" . ucfirst(str_replace('_', ' ', $key)) . "</th>";
                }

                echo "</tr></thead><tbody>";

                $seenTransactions = [];
                foreach ($getTransactions as $index => $transaction) {
                    if (!in_array($transaction['transaction_id'], $seenTransactions)) {
                        echo "<tr data-row-index='{$index}'>";
                        foreach ($transaction as $value) {
                            echo "<td>{$value}</td>";
                        }
                        echo "</tr>";
                        $seenTransactions[] = $transaction['transaction_id'];
                    }
                }

                echo "</tbody></table></div>";
            } else {
                echo "<p style='color:var(--text-muted); margin-top:2rem;'>No recent transactions found.</p>";
            }
        } else {
            echo "<p style='color:var(--text-muted);'>No linked accounts found. Please link an account to start.</p>";
        }

        echo <<<HTML
                    </div>
                </div>
            </div>
            <script>
                function toggleTable() {
                    var tableDiv = document.getElementById('linkedAccountsTable');
                    tableDiv.style.display = (tableDiv.style.display === 'none') ? 'block' : 'none';
                }

                function toggleFive() {
                    const rows = document.querySelectorAll("#transactionsTable tbody tr[data-row-index]");
                    const isFiltered = rows[rows.length - 1].style.display === 'none';
                    rows.forEach((row, idx) => {
                        row.style.display = (idx < 5 || !isFiltered) ? 'table-row' : 'none';
                    });
                    if (!isFiltered) {
                         rows.forEach((row, idx) => { if(idx >= 5) row.style.display = 'none'; });
                    } else {
                         rows.forEach((row) => { row.style.display = 'table-row'; });
                    }
                }
            </script>
        </body>
        </html>
        HTML;
    }

    public function handleActions() {
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            $account_id = $_GET['account_id'] ?? null;
            $user_id = $_GET['user_id'] ?? null;

            switch ($action) {
                case 'removeAccount':
                    if ($user_id && $account_id) {
                        $this->accountsController->removeLinkedAccount($user_id, $account_id);
                    }
                    break;

                case 'downloadMiniStatement':
                    if ($user_id) {
                        $this->downloadMiniStatement($user_id);
                    }
                    return;

                case 'disableAccount':
                    if ($account_id) {
                        $this->accountsController->disableAccount($account_id);
                    }
                    break;

                case 'activateAccount':
                    if ($account_id) {
                        $this->accountsController->activateAccount($account_id);
                    }
                    break;
            }

            header("Location: ?route=home&user_id=$user_id");
            exit;
        }
    }

    private function downloadMiniStatement($user_id) {
        $transactions = $this->transactionsModel->getTransactions($user_id);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="mini_statement_user_' . $user_id . '.csv"');

        $output = fopen("php://output", "w");

        if (!empty($transactions)) {
            fputcsv($output, array_keys($transactions[0]));
            foreach ($transactions as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);
        exit;
    }
}
