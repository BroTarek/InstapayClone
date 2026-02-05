<?php
class SystemOpsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }



public function getAllNonFinancialInstitutions($NonFinancialInstitutions_id) {

        $stmt = $this->db->prepare("SELECT * FROM NonFinancialInstitutions where NonFinancialInstitutions_id !=?");
        $stmt->execute([$NonFinancialInstitutions_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function addNonFinancialInstitution($name, $type) {
    $stmt = $this->db->prepare("INSERT INTO NonFinancialInstitutions (NonFinancialInstitutions_name, type) VALUES (?, ?)");
    return $stmt->execute([$name, $type]);
}


//
//    public function getAllNonFinancialInstitutions() {
//         $stmt = $this->db->prepare("SELECT * FROM NonFinancialInstitutions ");
//         $stmt->execute();
//         return $stmt->fetchAll(PDO::FETCH_ASSOC);
//     }
}

?>