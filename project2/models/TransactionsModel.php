<?php

class TransactionsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Create a new transaction
    public function createTransaction($user_id, $source_account_id, $dest_account_number, $amount, $institution_id, $type) {
        try {
            // Get the destination account information
            $destAccount = $this->getDestinationAccount($dest_account_number);
            if (!$destAccount) {
                throw new Exception('Destination account not found.');
            }

            // Log the transaction
            $transaction_id = $this->logTransaction(
                $user_id,
                $source_account_id,
                $dest_account_number,
                $type,
                $institution_id,
                $amount,
                'completed',
                'Transfer'
            );

            // Update the account balances
            $this->updateAccountBalance($source_account_id, -$amount);
            $this->updateAccountBalance($dest_account_number, $amount);

            return $transaction_id;
        } catch (Exception $e) {
            error_log("Transaction failed for user $user_id: " . $e->getMessage());
            return false;
        }
    }

    public function createTransactionForPayments($user_id, $source_account_id, $amount, $institution_id, $type, $status) {
        try {
            // Log the transaction
            $transaction_id = $this->logTransaction(
                $user_id,
                $source_account_id,
                $institution_id,
                $type,
                $institution_id,
                $amount,
                $status,
                'Bill'
            );

            // Update the account balance
            $this->updateAccountBalance($source_account_id, -$amount);

            return $transaction_id;
        } catch (Exception $e) {
            error_log("Payment transaction failed for user $user_id: " . $e->getMessage());
            return false;
        }
    }

    public function createTransactionForRequests($user_id, $source_account_id, $amount, $institution_id, $type, $status) {
        try {
            $name = $this->getMoneyLenderName($institution_id);
            // Log the transaction
            $transaction_id = $this->logTransaction(
                $user_id,
                $source_account_id,
                $name,
                $type,
                $name,
                $amount,
                $status,
                'Request'
            );

            return $transaction_id;
        } catch (Exception $e) {
            error_log("Request transaction failed for user $user_id: " . $e->getMessage());
            return false;
        }
    }

    // Get destination account details (account_id and institution_id)
    private function getDestinationAccount($account_number) {
        $stmt = $this->db->prepare("SELECT account_id, institution_id FROM accounts WHERE account_number = ?");
        $stmt->execute([$account_number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMoneyLenderName($IPN) {
        $stmt = $this->db->prepare("SELECT name FROM users WHERE IPN = ?");
        $stmt->execute([$IPN]);
        return $stmt->fetchColumn();
    }

    // Log the transaction into the database
    private function logTransaction($user_id, $source_account_id, $dest_account_number, $type, $dest_institution_id,
     $amount, $status, $category = 'General') {
        $transaction_id = 'txn_' . uniqid();
        $stmt = $this->db->prepare("
            INSERT INTO transactions (
                transaction_id, user_id, source_account,
                dest_type, dest_institution, dest_account,
                amount, status, timestamp, category
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, ?)
        ");
        $stmt->execute([
            $transaction_id,
            $user_id,
            $source_account_id,
            $type,
            $dest_institution_id,
            $dest_account_number,
            $amount,
            $status,
            $category
        ]);
        return $transaction_id;
    }

    // Update account balance (positive for credit, negative for debit)
    private function updateAccountBalance($account_id, $amount) {
        $stmt = $this->db->prepare("UPDATE accounts SET balance = balance + ? WHERE account_id = ?");
        $stmt->execute([$amount, $account_id]);
    }

    // Get all transactions made by a user, with enriched data
    public function getTransactions($user_id) {
        try {
            $stmt = $this->db->prepare("
                SELECT
                    t.*,
                    sender_inst.institution_name AS source_institution,
                    receiver_inst.institution_name AS dest_institution_name,
                    u.name AS dest_accountUserName
                FROM transactions t
                LEFT JOIN accounts sender_acc ON t.source_account = sender_acc.account_id
                LEFT JOIN institutions sender_inst ON sender_acc.institution_id = sender_inst.institution_id
                LEFT JOIN accounts dest_acc ON t.dest_account = dest_acc.account_number
                LEFT JOIN account_user_mappings aum ON dest_acc.account_id = aum.account_id
                LEFT JOIN users u ON aum.user_id = u.user_id
                LEFT JOIN institutions receiver_inst ON t.dest_institution = receiver_inst.institution_id
                WHERE t.user_id = ?
                ORDER BY t.timestamp DESC
            ");
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Transaction fetch error: " . $e->getMessage());
            return [];
        }
    }

    public function getAllTransactions(){
        $stmt = $this->db->prepare("SELECT * FROM transactions ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTransactionDetails($transaction_id){
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE transaction_id= ?");
        $stmt->execute([$transaction_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}