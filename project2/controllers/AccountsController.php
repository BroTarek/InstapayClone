<?php
require_once 'models/UserModel.php';
require_once 'models/AccountsModel.php';
require_once 'models/CentralBankProxyModel.php';
require_once 'views/AddAccountView.php';
require_once 'controllers/CentralBankProxyController.php';

class AccountsController {
    private $db;
    private $userModel;
    private $accountsModel;
    private $addAccountView;
    private $centralBankProxyController;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new UserModel($db);
        $this->accountsModel = new AccountsModel($db);
        $this->addAccountView = new AddAccountView($db);
        $this->centralBankProxyController = new CentralBankProxyController($db);
    }

    public function AddAccountFormController() {
        $user_id = $_GET['user_id'] ?? null;

        if (!$user_id) {
            echo "User ID is required.";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $account_number = $_POST['account_number'] ?? '';
            $registered_phone = $_POST['registered_phone'] ?? '';
            $currency = $_POST['currency'] ?? '';
            $institution_id = $_POST['institution_id'] ?? '';

            $account_id = $this->accountsModel->AddAccount($user_id, $account_number, $registered_phone, $currency, $institution_id);

            if (
                $account_id &&
                $this->centralBankProxyController->AccountBelongsToUser($user_id, $account_id)
            ) {
                $balance = $this->centralBankProxyController->getAccountBalance($account_id);
                header("Location: ?route=home&user_id=$user_id");


            } else {
                echo "Failed to add account.";
            }
        } else {
            $this->addAccountView->renderAddAccountForm();
        }
    }

    public function getLinkedAccounts($user_id) {
        return $this->accountsModel->getLinkedAccounts($user_id);
    }

    public function removeLinkedAccount($user_id, $account_id) {
        return $this->accountsModel->removeLinkedAccount($user_id, $account_id);
    }

    public function disableAccount($account_id) {
        return $this->accountsModel->disableAccount($account_id);
    }

    public function getAccountID($account_number) {
        return $this->accountsModel->getAccountID($account_number);
    }
    public function activateAccount($account_id) {
         if ($this->accountsModel->activateAccount($account_id)) {
             echo "Account activated successfully!";
         } else {
             echo "Failed to activate account.";
         }
    }

}
