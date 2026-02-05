<?php
require_once 'models/TransactionsModel.php';
require_once 'DatabaseSchema.php'; // Ensure this sets up $db connection

$db = getDatabaseConnection(); // Define this in your config if not already
$transactionsModel = new TransactionsModel($db);

$user_id = $_GET['user_id'] ?? 1;
$transactions = $transactionsModel->getTransactions($user_id);

// Force file download
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="mini_statement_user_' . $user_id . '.csv"');

$output = fopen("php://output", "w");

if (!empty($transactions)) {
    fputcsv($output, array_keys($transactions[0])); // headers
    foreach ($transactions as $row) {
        fputcsv($output, $row);
    }
}
fclose($output);
exit;
