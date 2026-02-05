<?php
class OTPServicesModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function insertOTP($user_id, $OTP) {
        $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        $stmt = $this->db->prepare("UPDATE users SET OTP = ?, expires_at = ? WHERE user_id = ?");
        return $stmt->execute([$OTP, $expiresAt, $user_id]);
    }

    public function getOTPByID($user_id) {
        $stmt = $this->db->prepare("SELECT OTP, expires_at FROM users WHERE user_id = ? ORDER BY expires_at DESC LIMIT 1");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyMobile($user_id) {
        $stmt = $this->db->prepare("UPDATE users SET is_verified = 1, verified_at = CURRENT_TIMESTAMP WHERE user_id = ?");
        return $stmt->execute([$user_id]);
    }

    public function IsVerified($user_id) {
        $stmt = $this->db->prepare("SELECT is_verified FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }
}
