<?php
require_once 'models/ComplainsModel.php';
require_once 'models/TransactionsModel.php';
require_once 'controllers/CentralBankProxyController.php';
require_once 'AbstractTransactionsModel.php';

class ResolveComplaintController {
    private $db;
    private $complainsModel;
    private $transactionsModel;
    private $centralBankProxyController;
    private $abstractTransactionsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->complainsModel = new ComplainsModel($db);  // Fixed: use $this->db
        $this->transactionsModel = new TransactionsModel($db);
        $this->centralBankProxyController = new CentralBankProxyController($db);
        $this->abstractTransactionsModel = new AbstractTransactionsModel($db);
    }

    public function getComplaintDetails($ComplainID){

      return $this->complainsModel->getComplainsByComplainID($ComplainID);
    }

    public function getFromComplains($complaint_id , $X){
       return $transaction_id = $this->getComplaintDetails($ComplainID)['X'];
    }
    public function getTransactionDetails($transaction_id){
       return  $transaction= $this->transactionsModel->getTransactionDetails($transaction_id);
    }

    public function getFromTransaction($x){
       return $transaction['x'];
    }

    public function CentralBankProxyValidation($user_id){
      return $this->centralBankProxyController->CentralBankProxyValidation($user_id);

    }
    public function AccountBelongsToUser($user_id ,$account_id){
       return $this->centralBankProxyController->AccountBelongsToUser($user_id ,$account_id);
    }

    public function validateSufficientBalance($source_account, $amount) {
        if (!$this->abstractTransactionsModel->hasSufficientBalance($source_account, $amount)) {
            throw new Exception("Insufficient balance for refund");
        }
    }


    public function escalateToCentralBank($transaction_id , $x) {
        $this->centralBankProxyController->EscalateToCB($transaction_id);

    }
    public function removeByComplainID($ComplainID){
     return $this->complainsModel->removeByComplainID($ComplainID);

    }


}
?>