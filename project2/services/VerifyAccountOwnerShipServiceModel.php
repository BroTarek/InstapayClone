

public function verifyAccountOwnership($user_id, $account_id) {
        $stmt = $this->db->prepare("
            insert account to user_id account table
        ");
        $stmt->execute([$user_id, $account_id]);
        return $stmt->fetchColumn() > 0;
}

public function linkBankAccount($user_id, $institution_id, $account_number, $routing_number = null, $account_type = 'checking') {
       try {
           $this->db->beginTransaction();

           // 1. Create the account record
           $account_id = 'acct_' . uniqid();
           $phone = $this->getUserPhone($user_id);

           $stmt = $this->db->prepare("INSERT INTO accounts
               (account_id, institution_id, account_number, registered_phone, balance, currency, is_active)
               VALUES (?, ?, ?, ?, 10000.0, 'USD', 1)");
           $stmt->execute([$account_id, $institution_id, $account_number, $phone]);

           // 2. Create the account-user mapping
           $mapping_id = 'map_' . uniqid();
           $stmt = $this->db->prepare("INSERT INTO account_user_mappings
               (mapping_id, user_id, account_id, is_primary, access_level, created_at)
               VALUES (?, ?, ?, 1, 'owner', CURRENT_TIMESTAMP)");
           $stmt->execute([$mapping_id, $user_id, $account_id]);

           // 3. Add additional metadata (would be in a separate table in real implementation)

           $this->db->commit();
           return true;
       } catch (PDOException $e) {
           $this->db->rollBack();
           error_log("Bank linking error: " . $e->getMessage());
           return false;
       }
   }