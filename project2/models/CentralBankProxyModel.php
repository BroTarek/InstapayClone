<?php
class CentralBankProxyModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function AccountBelongsToUser($user_id, $account_id) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM account_user_mappings
            WHERE user_id = ? AND account_id = ?
        ");
        $stmt->execute([$user_id, $account_id]);
        return $stmt->fetchColumn() > 0;
    }
    public function recordAccountBalance($account_id) {
        $balance = rand(100000, 999999); // This is a huge random value; adjust as needed

        $stmt = $this->db->prepare("UPDATE accounts SET balance = ? WHERE account_id = ?");
        return $stmt->execute([$balance, $account_id]);
    }

    public function getAccountBalance($account_id) {
        // Optional: check if user has access to this account
        $stmt = $this->db->prepare("SELECT balance FROM accounts WHERE account_id = ?");
        $stmt->execute([$account_id]);
        return $stmt->fetchColumn();
    }


}