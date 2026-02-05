<?php
require_once 'models/ComplainsModel.php';
class ComplainsController {
    private $db;
    private $complainsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->complainsModel = new ComplainsModel($db);
    }

    public function ComplainsCTLR() {
        $user_id = $_GET['user_id'] ?? null;

        if (!$user_id) {
            throw new Exception("User ID is required.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transactionID = $_POST['TransactionID'] ?? '';
            $complainInput = $_POST['ComplainsInput'] ?? '';

            if (empty($transactionID) || empty($complainInput)) {
                throw new Exception("Transaction ID and complaint text are required.");
            }

            $success = $this->complainsModel->logComplain(
                $user_id,
                $transactionID,
                $complainInput
            );

            if ($success) {
                header("Location: ?route=MakeAComplainView&user_id={$user_id}&success=1");
                exit;
            } else {
                throw new Exception("Failed to submit complaint.");
            }
        }
    }

    public function getUserComplaints($user_id) {
        return $this->complainsModel->getComplainsByUser($user_id);
    }
    public function getAllComplains() {
        return $this->complainsModel->getAllComplains();
    }
}
?>