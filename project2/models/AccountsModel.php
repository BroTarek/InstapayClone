<?php
class AccountsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }
    public function verifyAccountOwnership($user_id, $account_id) {
                   $stmt = $this->db->prepare("
                       SELECT
                       FROM account_user_mappings
                       WHERE user_id = ? AND account_id = ?
                   ");
                   $stmt->execute([$user_id, $account_id]);
                   return $stmt->fetchColumn() > 0;
    }
public function AddAccount($user_id, $account_number, $registered_phone, $currency, $institution_id) {
    // Check for existing account from same institution
    $checkStmt = $this->db->prepare("
        SELECT COUNT(*) FROM account_user_mappings
        WHERE user_id = ? AND institution_id = ?
    ");
    $checkStmt->execute([$user_id, $institution_id]);
    if ($checkStmt->fetchColumn() > 0) {
        error_log("User already has an account in this institution.");
        return false;
    }

    // Create new account
    $account_id = bin2hex(random_bytes(8)); // 16-char unique ID
    $stmt = $this->db->prepare("
        INSERT INTO accounts (
            account_id, account_number, registered_phone, currency,
            institution_id, is_active, balance
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $balance = 0.0;
    $success = $stmt->execute([
        $account_id,
        $account_number,
        $registered_phone,
        $currency,
        $institution_id,
        true,
        $balance
    ]);

    if (!$success) {
        $error = $stmt->errorInfo();
        error_log("Account insert failed: " . print_r($error, true));
        return false;
    }

    // Create user-account mapping
    $mapping_id = bin2hex(random_bytes(8));
    $created_at = date('Y-m-d H:i:s');

    $stmt2 = $this->db->prepare("
        INSERT INTO account_user_mappings (
            mapping_id, user_id, account_id, institution_id, is_primary, created_at
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    $success2 = $stmt2->execute([
        $mapping_id,
        $user_id,
        $account_id,
        $institution_id,
        false,
        $created_at
    ]);

    if (!$success2) {
        $error = $stmt2->errorInfo();
        error_log("Mapping insert failed: " . print_r($error, true));
        return false;
    }

    return $account_id;
}



public function getLinkedAccounts($user_id){
    try {
        $stmt = $this->db->prepare("
            SELECT
                a.account_id,
                a.account_number,
                a.registered_phone,
                a.balance,
                a.currency,
                a.is_active,
                i.institution_id,
                i.institution_name,
                i.type AS institution_type,  -- this retrieves the institution type
                m.is_primary,
                m.created_at AS linked_date
            FROM
                account_user_mappings m
            JOIN
                accounts a ON m.account_id = a.account_id
            JOIN
                institutions i ON a.institution_id = i.institution_id
            WHERE
                m.user_id = ?
            ORDER BY
                m.is_primary DESC, i.institution_name
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to get linked accounts: " . $e->getMessage());
        return [];
    }
}


      public function getInstitutionName($institution_id) {
             $stmt = $this->db->prepare("SELECT institution_name FROM institutions WHERE institution_id = ?");
             $stmt->execute([$institution_id]);
             return  $stmt->fetchColumn();


      }public function getInstitutionType($institution_id) {
                    $stmt = $this->db->prepare("SELECT type FROM institutions WHERE institution_id = ?");
                    $stmt->execute([$institution_id]);
                    return  $stmt->fetchColumn();


      }
      public function getAllInstitutionsFinancialOnSystem() {
                try {
                    $stmt = $this->db->prepare("SELECT * FROM institutions WHERE type != 'others'");
                    $stmt->execute();
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    error_log("Failed to get institutions: " . $e->getMessage());
                    return ["hankalolo"];
                }
      }
      public function getAllInstitutionsNonFinancialOnSystem() {
                       try {
                           $stmt = $this->db->prepare("SELECT * FROM institutions WHERE type = 'others'");
                           $stmt->execute();
                           return $stmt->fetchAll(PDO::FETCH_ASSOC);
                       } catch (PDOException $e) {
                           error_log("Failed to get institutions: " . $e->getMessage());
                           return ["hankalolo"];
                       }
      }



    public function getAccountID($account_number) {
        $stmt = $this->db->prepare("SELECT account_id FROM accounts WHERE account_number = ?");
        $stmt->execute([$account_number]);
        return $stmt->fetchColumn();
    }

public function removeLinkedAccount($user_id, $account_id) {
    try {
        $stmt = $this->db->prepare("
            DELETE FROM account_user_mappings
            WHERE user_id = ? AND account_id = ?
        ");
        return $stmt->execute([$user_id, $account_id]);
    } catch (PDOException $e) {
        error_log("Failed to remove linked account: " . $e->getMessage());
        return false;
    }
}


    public function disableAccount($account_id) {
        // Disable the account
        $stmt = $this->db->prepare("UPDATE accounts SET is_active = 0 WHERE account_id = ?");
        $stmt->execute([$account_id]);
        return $stmt->rowCount() > 0;
    }
    public function activateAccount($account_id) {
      $stmt = $this->db->prepare("UPDATE accounts SET is_active = 1 WHERE account_id = ?");
      return $stmt->execute([$account_id]);
    }


    // Other methods...

}