<?php
require_once 'models/SystemOpsModel.php';
require_once 'controllers/SystemOpsController.php';

class SystemOpsView {
    private $systemOpsController;

    public function __construct($db) {
        $this->systemOpsController = new SystemOpsController($db);
    }

    public function renderSystemOpsPage() {
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>System Operations Dashboard</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
                    background-color: #f4f4f9;
                }

                .system-ops-container {
                    width: 90%;
                    max-width: 1200px;
                    margin: 30px auto;
                    background-color: #ffffff;
                    padding: 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                }

                .header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 20px;
                    border-bottom: 2px solid #efefef;
                    padding-bottom: 10px;
                }

                .header h2 {
                    margin: 0;
                    font-size: 24px;
                    color: #333;
                }

                .header .refresh-btn,
                .header .action-btn {
                    padding: 8px 15px;
                    border: none;
                    background-color: #4CAF50;
                    color: #fff;
                    cursor: pointer;
                    border-radius: 5px;
                    transition: background-color 0.3s;
                }

                .header .refresh-btn:hover,
                .header .action-btn:hover {
                    background-color: #45a049;
                }

                .alert {
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 5px;
                }

                .alert-success {
                    background-color: #d4edda;
                    color: #155724;
                }

                .alert-danger {
                    background-color: #f8d7da;
                    color: #721c24;
                }

                .data-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px;
                }

                .data-table th,
                .data-table td {
                    padding: 12px 15px;
                    border: 1px solid #efefef;
                    text-align: left;
                }

                .data-table th {
                    background-color: #f4f4f4;
                    font-weight: bold;
                    color: #333;
                }

                .data-table td {
                    background-color: #ffffff;
                    color: #666;
                }

                .data-table tr:nth-child(even) td {
                    background-color: #f9f9f9;
                }

                .action-btns {
                    text-align: center;
                }

                .action-btn {
                    padding: 6px 12px;
                    font-size: 14px;
                    background-color: #007bff;
                    color: white;
                    border: none;
                    cursor: pointer;
                    border-radius: 5px;
                    transition: background-color 0.3s;
                }

                .action-btn:hover {
                    background-color: #0056b3;
                }

                .no-data {
                    text-align: center;
                    font-size: 18px;
                    color: #888;
                    padding: 20px;
                }

                /* Responsive Design */
                @media (max-width: 768px) {
                    .system-ops-container {
                        width: 100%;
                        padding: 15px;
                    }

                    .header {
                        flex-direction: column;
                        align-items: flex-start;
                    }

                    .header h2 {
                        font-size: 20px;
                    }

                    .data-table th, .data-table td {
                        padding: 10px 12px;
                    }
                }
            </style>
        </head>
        <body>
        <div class="system-ops-container">
            <div class="header">
                <h2>System Operations Dashboard</h2>
                <div>
                    <button class="refresh-btn" onclick="window.location.href='?route=ManageNonFinancialInstitutions'">Manage Non FinancialInstitutions</button>
                    <button class="action-btn resolve-btn" onclick="window.location.href='?route=ManageFinancialInstitutions'">
                        Manage Financial Institutions
                    </button>
                    <button class="refresh-btn" onclick="window.location.href='?route=SystemRules'">System Rules</button>

                </div>
            </div>
        HTML;

        $success = $_GET['success'] ?? false;
        if ($success) {
            echo '<div class="alert alert-success">Action completed successfully!</div>';
        }

        try {
            $complaints = $this->systemOpsController->getAllComplaints();
            $transactions = $this->systemOpsController->getAllTransactions();

            $this->renderTransactionsTable($transactions);
            $this->renderComplaintsTable($complaints);

        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }

        echo <<<HTML
        </div> <!-- close system-ops-container -->
        </body>
        </html>
        HTML;
    }

    private function renderTransactionsTable(array $transactions) {
        if (empty($transactions)) {
            echo '<div class="no-data">No transactions found.</div>';
            return;
        }

        echo '<h3>All Transactions</h3>';
        echo '<table class="data-table"><thead><tr>';
        foreach (array_keys($transactions[0]) as $column) {
            echo "<th>" . htmlspecialchars(ucwords(str_replace('_', ' ', $column))) . "</th>";
        }
        echo '</tr></thead><tbody>';

        foreach ($transactions as $transaction) {
            echo '<tr>';
            foreach ($transaction as $value) {
                echo '<td>' . htmlspecialchars($value) . '</td>';
            }
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    private function renderComplaintsTable(array $complaints) {
        if (empty($complaints)) {
            echo '<div class="no-data">No complaints found.</div>';
            return;
        }

        echo '<h3>All Complaints</h3>';
        echo '<table class="data-table"><thead><tr>';
        foreach (array_keys($complaints[0]) as $column) {
            echo "<th>" . htmlspecialchars(ucwords(str_replace('_', ' ', $column))) . "</th>";
        }
        echo '<th>Actions</th></tr></thead><tbody>';

        foreach ($complaints as $complaint) {
            echo '<tr>';
            foreach ($complaint as $value) {
                echo '<td>' . htmlspecialchars($value) . '</td>';
            }

            $complaintID = htmlspecialchars($complaint['ComplainID']);
            echo <<<HTML
            <td class="action-btns">
                <button class="action-btn resolve-btn"
                        onclick="window.location.href='?route=ResolveComplaintView&amp;complaint_id={$complaintID}'">
                    Resolve
                </button>
            </td>
            HTML;

            echo '</tr>';
        }

        echo '</tbody></table>';
    }
}
?>
