<?php
require_once 'models/SystemOpsModel.php';
require_once 'models/ComplainsModel.php';
require_once 'models/TransactionsModel.php';

class SystemOpsController {
    private $db;
    private $complainsModel;
    private $transactionsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->complainsModel = new ComplainsModel($db);
        $this->transactionsModel = new TransactionsModel($db);
    }

    public function getAllComplaints() {
        try {
            return $this->complainsModel->getAllComplains();
        } catch (PDOException $e) {
            throw new Exception("Failed to retrieve complaints: " . $e->getMessage());
        }
    }

    public function getAllTransactions() {
        try {
            return $this->transactionsModel->getAllTransactions();
        } catch (PDOException $e) {
            throw new Exception("Failed to retrieve transactions: " . $e->getMessage());
        }
    }

    public function handleSystemOperation() {
        // Add methods for specific system operations
    }
}
?>