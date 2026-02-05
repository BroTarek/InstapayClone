<?php
class UserModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }
    public function getUserById($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserPhone($user_id) {
           $stmt = $this->db->prepare("SELECT phone_number FROM users WHERE user_id = ?");
           $stmt->execute([$user_id]);
           return $stmt->fetchColumn();
    }

     public function getUserIDBySSN($SSN) {
           $stmt = $this->db->prepare("SELECT user_id FROM users WHERE SSN = ?");
           $stmt->execute([$SSN]);
           return $stmt->fetchColumn();
     }
      public function getUserIPNByID($user_id) {
            $stmt = $this->db->prepare("SELECT IPN FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            return $stmt->fetchColumn();
      }

public function register($name, $phone, $pass, $email, $SSN, $profilePath) {
    // Hash the password for safety
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    
    // Generate IPN based on email and SSN
    $ipn = $this->generateIPN($email, $SSN);

    // Prepare the SQL query
    $stmt = $this->db->prepare("INSERT INTO users (name, phone_number, pass, email, SSN, profile_picture, IPN) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Execute the statement with the provided parameters
    return $stmt->execute([$name, $phone, $hashed_pass, $email, $SSN, $profilePath, $ipn]);
}

public function updateUser($user_id, $name, $phone, $pass, $email, $SSN, $profilePath) {
    // Hash the password for safety
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    $ipn = $this->generateIPN($email, $SSN);
    $stmt = $this->db->prepare("
        UPDATE users
        SET name = ?, phone_number = ?, pass = ?, email = ?, SSN = ?, profile_picture = ?, IPN = ?
        WHERE user_id = ?
    ");
    return $stmt->execute([$name, $phone, $hashed_pass, $email, $SSN, $profilePath, $ipn, $user_id]);
}


// Function to generate IPN (unique identifier) based on email and SSN
private function generateIPN($email, $SSN) {
    // Combine email and SSN to generate a unique IPN
    // You can hash the combination for uniqueness and security
    $combined = $email . $SSN;
    $ipn = hash('sha256', $combined); // SHA-256 is a good hash function for this
    return $ipn;
}







}