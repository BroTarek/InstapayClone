<?php
require_once 'OTPServices.php';
require_once 'views/OTPView.php';

                                 require_once 'controllers/AccountsController.php';
                                 require_once 'controllers/OTPController.php';
                                 require_once 'controllers/UsersController.php';
                                 require_once 'controllers/ValidationController.php';
                                 require_once 'controllers/CentralBankProxyController.php';

                                 require_once 'models/AccountsModel.php';
                                 require_once 'models/CentralBankProxyModel.php';
                                 require_once 'models/OTPModel.php';
                                 require_once 'models/OTPServicesModel.php';
                                 require_once 'models/UserModel.php';

class OTPController
{
    private $db;
    private $OTPServicesModel;
    private $OTPView;


    public function __construct($db) {
        $this->db = $db;
        $this->OTPServicesModel = new OTPServicesModel($db);
        $this->OTPView =  new OTPView();
        $this->OTPServices =  new OTPServices($db);
    }

   public function OTPFormController() {
       $user_id = $_GET["user_id"] ?? null;
       if (!$user_id) throw new Exception("User ID not provided");

       try {
           if ($_SERVER['REQUEST_METHOD'] === 'POST') {
               $OTP = $_POST['OTP'];
//                var_dump($_POST);

               if ($this->OTPServices->validateOTP($user_id, $OTP)) {
                   $this->OTPServices->verifyMobile($user_id);
                   return true;  // SUCCESS
               } else {
                   throw new Exception("OTP validation failed. Please try again.");
               }
           } else {
               $OTP = $this->OTPServicesModel->getOTPByID($user_id);
               $this->OTPView->OTPForm($OTP, $user_id);
               return false; // still waiting
           }
       } catch (Exception $e) {
           echo $e->getMessage();
           return false;
       }
   }

}

