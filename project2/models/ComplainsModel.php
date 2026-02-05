<?php
class ComplainsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function logComplain($user_id, $transactionID, $complainInput) {
        $stmt = $this->db->prepare("INSERT INTO Complains (transaction_id, ComplainerID, Complain) VALUES (?, ?, ?)");
        return $stmt->execute([$transactionID, $user_id, $complainInput]);
    }

    public function getComplainsByUser($ComplainerID) {
        $stmt = $this->db->prepare("SELECT * FROM Complains WHERE ComplainerID = ?");
        $stmt->execute([$ComplainerID]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getComplainsByComplainID($ComplainID) {
        $stmt = $this->db->prepare("SELECT * FROM Complains WHERE ComplainID = ?");
        $stmt->execute([$ComplainID]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function removeByComplainID($ComplainID) {
        $stmt = $this->db->prepare("DELETE FROM Complains WHERE ComplainID = ?");
        return $stmt->execute([$ComplainID]); // DELETE doesn't return rows
    }


    public function getAllComplains() {
        $stmt = $this->db->prepare("SELECT * FROM Complains ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>