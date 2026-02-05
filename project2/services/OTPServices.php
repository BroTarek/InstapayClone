<?php
require_once 'models/OTPServicesModel.php';

class OTPServices {
    private $OTPServicesModel;

    public function __construct($db) {
        $this->OTPServicesModel = new OTPServicesModel($db);
    }

    public function generateOTP($user_id) {
        $OTP = rand(100000, 999999);
        $this->OTPServicesModel->insertOTP($user_id, $OTP);
        return $OTP;
    }

   public function validateOTP($user_id, $enteredOTP) {
       $otpData = $this->OTPServicesModel->getOTPByID($user_id);
       if (!$otpData) {
           echo "No OTP record found.";
           return false;
       }

       $now = new DateTime();
       $expiresAt = new DateTime($otpData['expires_at']);

       if ($now > $expiresAt) {
           echo "OTP expired.";
           return false;
       }

       if ($otpData['OTP'] != $enteredOTP) {
           echo "Incorrect OTP.";
           return false;
       }

       return true;
   }


    public function verifyMobile($user_id) {
        return $this->OTPServicesModel->verifyMobile($user_id);
    }
}
?>
