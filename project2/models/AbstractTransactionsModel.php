<?php
class AbstractTransactionsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }



    public function hasSufficientBalance($account_id, $amount) {
        $stmt = $this->db->prepare("SELECT balance FROM accounts WHERE account_id = ?");
        $stmt->execute([$account_id]);
        $balance = $stmt->fetchColumn();
        if ($balance>$amount) return true;
        return false;
    }
public function deductBalance($account_id, $amount, $user_id) {
    // Check if the account is mapped to the user
    $stmt = $this->db->prepare("
        SELECT a.account_id, a.balance
        FROM accounts a
        JOIN account_user_mappings m ON a.account_id = m.account_id
        WHERE m.user_id = ? AND a.account_id = ?
    ");
    $stmt->execute([$user_id, $account_id]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        echo "<p style='color:red;'>❌ Account not linked to user via account_user_mappings.</p>";
        return false;
    }

    // Check if sufficient balance
    if ($account['balance'] < $amount) {
        echo "<p style='color:red;'>❌ Insufficient balance. Available: " . $account['balance'] . "</p>";
        return false;
    }

    // Deduct balance
    $stmt = $this->db->prepare("
        UPDATE accounts
        SET balance = balance- ?
        WHERE account_id = ?
    ");
    $stmt->execute([$amount, $account_id]);

    echo "<p style='color:green;'>✅ Balance deducted successfully.</p>";
    return true;
}

public function addBalance($transfer_mode, $receiver, $amount, $institution_id) {
    try {
        if ($transfer_mode === "IPN") {
            // Step 1: Get user_id using the receiver IPN
            $stmt = $this->db->prepare("SELECT user_id FROM users WHERE IPN = :ipn");
            $stmt->execute([':ipn' => $receiver]);
            $user_id = $stmt->fetchColumn();

            if (!$user_id) {
                throw new Exception("User with IPN {$receiver} not found.");
            }

            // Step 2: Get account_id using user_id and institution_id
            $stmt = $this->db->prepare("
                SELECT accounts.account_id
                FROM accounts
                JOIN account_user_mappings
                  ON accounts.account_id = account_user_mappings.account_id
                WHERE account_user_mappings.user_id = :user_id
                  AND account_user_mappings.institution_id = :institution_id
            ");
            $stmt->execute([
                ':user_id' => $user_id,
                ':institution_id' => $institution_id
            ]);

            $account_id = $stmt->fetchColumn();

            if (!$account_id) {
                throw new Exception("Account not found for user $user_id in institution $institution_id.");
            }

        } else {
            // Transfer by account number
            $stmt = $this->db->prepare("
                SELECT account_id FROM accounts
                WHERE account_number = :account_number
                  AND institution_id = :institution_id
            ");
            $stmt->execute([
                ':account_number' => $receiver,
                ':institution_id' => $institution_id
            ]);

            $account = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$account) {
                throw new Exception("Account not found for account number $receiver in institution $institution_id.");
            }

            $account_id = $account['account_id'];
        }

        // Step 3: Update the account balance
        $stmt = $this->db->prepare("
            UPDATE accounts
            SET balance = balance + :amount
            WHERE account_id = :account_id
        ");
        $stmt->execute([
            ':amount' => $amount,
            ':account_id' => $account_id
        ]);

        echo "✅ Balance successfully added.\n";
        return true;

    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        return false;
    }
}



    private function getDestinationAccount($account_number) {
        $stmt = $this->db->prepare("SELECT account_id, institution_id FROM accounts WHERE account_number = ?");
        $stmt->execute([$account_number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }




}
