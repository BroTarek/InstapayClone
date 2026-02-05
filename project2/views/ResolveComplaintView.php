<?php
require_once 'controllers/ResolveComplaintController.php';

class ResolveComplaintView {
    private $ResolveComplaintController;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->ResolveComplaintController = new ResolveComplaintController($db);
    }

    public function renderResolutionPage() {
        $complaint_id = $_GET['complaint_id'] ?? null;
        $message = '';


        try {
            // Get complaint and transaction details
            $complaintDetails = $this->ResolveComplaintController->getComplaintDetails($complaint_id);
            $transactionDetails = $this->ResolveComplaintController->getTransactionDetails($complaintDetails['transaction_id']);

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['validate_user'])) {
                    $this->ResolveComplaintController->CentralBankProxyValidation($transactionDetails['user_id']);
                    $message = "✅ User validated with Central Bank Proxy.";
                }

                if (isset($_POST['check_account'])) {
                    $this->ResolveComplaintController->AccountBelongsToUser(
                        $transactionDetails['user_id'],
                        $transactionDetails['account_id']
                    );
                    $message = "✅ Account belongs to user.";
                }
                if (isset($_POST['check_balance'])) {
                    $this->ResolveComplaintController->validateSufficientBalance(
                        $transactionDetails['source_account'],
                        $transactionDetails['amount']
                    );
                    $message = "✅ Account has Sufficient Balance.";
                }

                if (isset($_POST['return'])) {
                         $this->ResolveComplaintController->removeByComplainID($complaint_id);
                         header("Location: /?route=SystemOpsView&user_id=1");
                         exit;

                }

                if (isset($_POST['escalate'])) {
                    // No redirect, just show message
                    $this->ResolveComplaintController->escalateToCentralBank($complaintDetails['transaction_id'], false);
                    $message = "✅ Escalated to Central Bank successfully.";
                    // Stop further processing
//                     echo $this->styledPage($complaintDetails, $transactionDetails, $message);
//                     return;
                }
            }

            echo $this->styledPage($complaintDetails, $transactionDetails, $message);

        } catch (Exception $e) {
            $message = "❌ Error: " . $e->getMessage();
            echo $this->styledPage([], [], $message);
        }
    }

    private function styledPage($complaintDetails, $transactionDetails, $message) {
        // Convert arrays to table rows
        $complaintRows = '';
        foreach ($complaintDetails as $key => $value) {
            $complaintRows .= "<tr><td>$key</td><td>$value</td></tr>";
        }

        $transactionRows = '';
        foreach ($transactionDetails as $key => $value) {
            $transactionRows .= "<tr><td>$key</td><td>$value</td></tr>";
        }

        return <<<HTML
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f6f9;
                padding: 20px;
            }
            h2 {
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 30px;
            }
            th, td {
                padding: 12px 16px;
                border: 1px solid #ccc;
            }
            th {
                background-color: #2e6da4;
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            form button {
                padding: 10px 16px;
                margin: 6px;
                border: none;
                border-radius: 4px;
                background-color: #337ab7;
                color: white;
                cursor: pointer;
            }
            form button:hover {
                background-color: #286090;
            }
            .message {
                padding: 12px;
                background-color: #d9edf7;
                border: 1px solid #bce8f1;
                color: #31708f;
                margin-bottom: 20px;
            }
        </style>

        <h2>Complaint Resolution</h2>

        <div class="message">$message</div>

        <h3>Complaint Details</h3>
        <table>
            <thead><tr><th>Field</th><th>Value</th></tr></thead>
            <tbody>$complaintRows</tbody>
        </table>

        <h3>Transaction Details</h3>
        <table>
            <thead><tr><th>Field</th><th>Value</th></tr></thead>
            <tbody>$transactionRows</tbody>
        </table>

        <form method="POST">
            <button name="validate_user">✅ Validate User with CB</button>
            <button name="check_account">🔍 Check Account Ownership</button>
            <button name="check_balance">💰 Check Balance</button>
            <button name="escalate">🚨 Escalate to Central Bank</button>
            <button name="return">return</button>
        </form>
    HTML;
    }





}
?>