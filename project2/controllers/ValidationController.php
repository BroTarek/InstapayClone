<?php
require_once 'controllers/OTPController.php';
require_once 'controllers/CentralBankProxyController.php';
require_once 'views/home.php';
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
class ValidationController
{
    private $db;
    private $OTPController;
    private $OTPServicesModel;
    private $CentralBankProxyController;
    private $home;

    public function __construct($db) {
        $this->db = $db;
        $this->OTPController = new OTPController($db);
        $this->OTPServicesModel = new OTPServicesModel($db);
        $this->CentralBankProxyController = new CentralBankProxyController($db);
        $this->home = new home($db);
    }

   public function validation() {
       $user_id = $_GET['user_id'] ?? null;
       if (!$user_id) {
           echo "User ID is required.";
           return;
       }

       $otpVerified = $this->OTPController->OTPFormController();

       if (
           $otpVerified &&
           $this->OTPServicesModel->IsVerified($user_id) &&
           $this->CentralBankProxyController->CentralBankProxyValidation($user_id)
       ) {
           header("Location: /?route=home&user_id=" . urlencode($user_id));
//            $this->home->homePage(); // Success flow
       }
   }

}
