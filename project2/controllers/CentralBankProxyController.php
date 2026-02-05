<?php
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

class CentralBankProxyController
{
    private $db;
    private $UserModel;
    private $CentralBankProxyModel;
    public function __construct($db) {
        $this->db = $db;
        $this->UserModel =  new UserModel($db);
        $this->CentralBankProxyModel = new CentralBankProxyModel($db);
    }

    public function CentralBankProxyValidation($user_id) {
        if( $this->UserModel->getUserPhone($user_id)){
          return true;
        }
        else false;
    }
    public function AccountBelongsToUser($user_id ,$account_id) {
            if( $this->CentralBankProxyModel->AccountBelongsToUser($user_id , $account_id) ){
              return true;
            }
            else false;
    }
    public function getAccountBalance($account_id) {
             $this->CentralBankProxyModel->recordAccountBalance($account_id);
             return $this->CentralBankProxyModel->getAccountBalance($account_id);
    }

    public function EscalateToCB($transaction_id){
        return true;
    }

}








