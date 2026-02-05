<?php
require_once "AbstractTransactionsModel.php";
require_once "models/TransactionsModel.php";

class TransactionController {
    private $db;
    private $userModel;
    private $accountsModel;
    private $centralBankProxyController;
    private $centralBankProxyModel;
    private $AbstractTransactionsModel;
    private $BankTransferModel;
    private $TransactionsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new UserModel($db);
        $this->accountsModel = new AccountsModel($db);
        $this->centralBankProxyController = new CentralBankProxyController($db);
        $this->centralBankProxyModel = new CentralBankProxyModel($db);
        $this->AbstractTransactionsModel = new AbstractTransactionsModel($db);
        $this->TransactionsModel = new TransactionsModel($db);
        // $this->BankTransferModel = new BankTransferModel($db);
    }


    public function RequestMoneyCTLR(){

              $user_id = $_GET['user_id'] ?? null;

              if (!$user_id) {
                  echo "User ID is required.";
                  return;
              }

              // Get form POST data
              $RequestingWallet = $_POST['RequestingWallet'] ?? null;
              $sender_ipn = $_POST['sender_ipn'] ?? null;
              $amount = $_POST['amount'] ?? null;
//               $name=$this->transactionsModel->getMoneyLenderName($sender_ipn);

              echo "<h3>Requested Transfer Data:</h3>";
              echo "<pre>";
              print_r([
                  'user_id' => $user_id,
                  'RequestingWallet' => $RequestingWallet,
                  'sender_ipn' => $sender_ipn,
                  'amount' => $amount,
                  'name'=>$name
              ]);
              echo "</pre>";
              // Proceed with further logic like storing transaction or processing
              echo "<p style='color:green;'>Data is valid and ready for processing.</p>";


              $transaction_id = $this->TransactionsModel->createTransactionForPayments(
                  $user_id,
                  $RequestingWallet,  // Assuming from_account is the source account ID
                  $amount,
                  $sender_ipn,
                  'Requesting Money' ,
                   'pending'// Assuming transfer_mode represents the type (e.g., 'bank', 'wallet', etc.)
              );

    }

    public function BankTransactionCTLR() {
        $user_id = $_GET['user_id'] ?? null;

        if (!$user_id) {
            echo "User ID is required.";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get form POST data
            $from_account = $_POST['from_account'] ?? null;
            $recipient_type = $_POST['recipient_type'] ?? null;
            $receiver_ipn = $_POST['receiver_ipn'] ?? null;
            $receiver_bank_number = $_POST['receiver_bank_number'] ?? null;
            $receiver_wallet = $_POST['receiver_wallet_number'] ?? null;
            $receiver_prepaid = $_POST['receiver_prepaid_number'] ?? null;
            $to_account = $_POST['to_account'] ?? null;
            $amount = $_POST['amount'] ?? null;
            $transfer_mode = $_POST['transfer_mode'] ?? null;
            $split_percentage = $_POST['split_percentage'] ?? null;

            // Determine receiver input based on type
            $receiver = match ($recipient_type) {
                'IPN' => $receiver_ipn,
                'bank' => $receiver_bank_number,
                'wallet' => $receiver_wallet,
                'prepaidCard' => $receiver_prepaid,
                default => null
            };

            // Debug print all collected data
            echo "<h3>Received Transfer Data:</h3>";
            echo "<pre>";
            print_r([
                'user_id' => $user_id,
                'from_account' => $from_account,
                'recipient_type' => $recipient_type,
                'receiver' => $receiver,
                'to_account' => $to_account,
                'amount' => $amount,
                'transfer_mode' => $transfer_mode,
                'split_percentage' => $split_percentage
            ]);
            echo "</pre>";

            // Optional: Validate ownership of account
            $accountBelongs = $this->centralBankProxyController->AccountBelongsToUser($user_id, $from_account);
            if (!$accountBelongs) {
                echo "<p style='color:red;'>Account does not belong to the user.</p>";
                return;
            }

            $hasSufficientBalance = $this->AbstractTransactionsModel->hasSufficientBalance($from_account, $amount);
            if (!$hasSufficientBalance) {
                echo "<p style='color:red;'>Account does not has Sufficient Balance.</p>";
                return;
            }

            // Start Database Transaction for Atomicity
            $this->db->beginTransaction();

            try {
                // Deduct from source
                if (!$this->AbstractTransactionsModel->deductBalance($from_account, $amount, $user_id)) {
                    throw new Exception("Failed to deduct balance.");
                }

                // Add to destination
                if (!$this->AbstractTransactionsModel->addBalance($recipient_type, $receiver, $amount, $to_account)) {
                    throw new Exception("Failed to add balance to destination.");
                }

                // Record transaction
                $transaction_id = $this->TransactionsModel->createTransaction(
                    $user_id,
                    $from_account,
                    $receiver,
                    $amount,
                    $to_account,
                    $transfer_mode
                );

                if (!$transaction_id) {
                    throw new Exception("Failed to create transaction record.");
                }

                // Commit the transaction
                $this->db->commit();
                echo "<p style='color:green;'>✅ Transaction completed successfully.</p>";

            } catch (Exception $e) {
                // Rollback if anything fails
                $this->db->rollBack();
                echo "<p style='color:red;'>❌ Transaction failed: " . $e->getMessage() . "</p>";
            }
        }
    }

    public function WalletTransactionCTLR() {
        $user_id = $_GET['user_id'] ?? null;

        if (!$user_id) {
            echo "User ID is required.";
            return;
        }

        // Get form POST data
        $from_account = $_POST['from_account'] ?? null;
        $recipient_type = $_POST['recipient_type'] ?? null;
        $receiver_ipn = $_POST['receiver_ipn'] ?? null;
        $receiver_bank_number = $_POST['receiver_bank'] ?? null;
        $receiver_wallet = $_POST['receiver_wallet'] ?? null;
        $receiver_prepaid = $_POST['receiver_prepaid'] ?? null;
        $to_account = $_POST['to_account'] ?? null;
        $amount = $_POST['amount'] ?? null;
        $transfer_mode = $_POST['transfer_mode'] ?? null;
        $split_percentage = $_POST['split_percentage'] ?? null;

        // Determine receiver input based on type
        $receiver = match ($recipient_type) {
            'IPN' => $receiver_ipn,
            'bank' => $receiver_bank_number,
            'wallet' => $receiver_wallet,
            'prepaidCard' => $receiver_prepaid,
            default => null
        };

        // Debug print all collected data
        echo "<h3>Received Transfer Data:</h3>";
        echo "<pre>";
        print_r([
            'user_id' => $user_id,
            'from_account' => $from_account,
            'recipient_type' => $recipient_type,
            'receiver' => $receiver,
            'to_account' => $to_account,
            'amount' => $amount,
            'transfer_mode' => $transfer_mode,
            'split_percentage' => $split_percentage
        ]);
        echo "</pre>";

        // Optional: Validate ownership of account
        $accountBelongs = $this->centralBankProxyController->AccountBelongsToUser($user_id, $from_account);
        if (!$accountBelongs) {
            echo "<p style='color:red;'>Account does not belong to the user.</p>";
            return;
        }

        $hasSufficientBalance = $this->AbstractTransactionsModel->hasSufficientBalance($from_account, $amount);
        if (!$hasSufficientBalance) {
            echo "<p style='color:red;'>Account does not has Sufficient Balance.</p>";
            return;
        }

        // Start Database Transaction for Atomicity
        $this->db->beginTransaction();

        try {
            // Deduct from source
            if (!$this->AbstractTransactionsModel->deductBalance($from_account, $amount, $user_id)) {
                throw new Exception("Failed to deduct balance.");
            }

            // Add to destination
            if (!$this->AbstractTransactionsModel->addBalance($recipient_type, $receiver, $amount, $to_account)) {
                throw new Exception("Failed to add balance to destination.");
            }

            // Record transaction
            $transaction_id = $this->TransactionsModel->createTransaction(
                $user_id,
                $from_account,
                $receiver,
                $amount,
                $to_account,
                $transfer_mode
            );

            if (!$transaction_id) {
                throw new Exception("Failed to create transaction record.");
            }

            // Commit the transaction
            $this->db->commit();
            echo "<p style='color:green;'>✅ Wallet transaction completed successfully.</p>";

        } catch (Exception $e) {
            // Rollback if anything fails
            $this->db->rollBack();
            echo "<p style='color:red;'>❌ Wallet transaction failed: " . $e->getMessage() . "</p>";
        }
    }

    public function ForeignExchangeCTLR() {
        $user_id = $_GET['user_id'] ?? null;

        if (!$user_id) {
            echo "User ID is required.";
            return;
        }

        // Get form POST data
        $from_account = $_POST['from_account'] ?? null;
        $from_currency = $_POST['from_currency'] ?? null;
        $to_currency = $_POST['to_currency'] ?? null;
        $amount = $_POST['amount'] ?? null;

        $usersAccounts = $this->accountsModel->getLinkedAccounts($user_id);

        function getAccountsByCurrency($usersAccounts, $to_currency) {
            return array_filter($usersAccounts, function($account) use ($to_currency) {
                return strtoupper($account['currency']) === strtoupper($to_currency);
            });
        }

        // Get accounts with matching currency
        $filteredAccounts = getAccountsByCurrency($usersAccounts, $to_currency);
        // Check if we have any results
        if (empty($filteredAccounts)) {
            throw new Exception("No accounts found with currency: " . $to_currency);
        }

        // Get the first account's ID
        $firstAccountNumber = reset($filteredAccounts)['account_number'];
        $firstAccountInstitution_id = reset($filteredAccounts)['institution_id'];

        echo "<h3>Received Transfer Data:</h3>";
        echo "<pre>";
        print_r([
            'accountBelongs' => $this->centralBankProxyController->AccountBelongsToUser($user_id, $from_account),
            'user_id' => $user_id,
            'from_currency' => $from_currency,
            'to_currency' => $to_currency,
            'amount' => $amount,
            'to_account' => $firstAccountNumber,
            'transfer_mode' => 'else',
        ]);
        echo "</pre>";

        // Optional: Validate ownership of account
        $accountBelongs = $this->centralBankProxyController->AccountBelongsToUser($user_id, $from_account);
        if (!$accountBelongs) {
            echo "<p style='color:red;'>Account does not belong to the user.</p>";
            return;
        }

        $hasSufficientBalance = $this->AbstractTransactionsModel->hasSufficientBalance($from_account, $amount);
        if (!$hasSufficientBalance) {
            echo "<p style='color:red;'>Account does not has Sufficient Balance.</p>";
            return;
        }

        // Proceed with further logic like storing transaction or processing
        echo "<p style='color:green;'>Data is valid and ready for processing.</p>";
        $this->AbstractTransactionsModel->deductBalance($from_account, $amount, $user_id);

        $this->AbstractTransactionsModel->addBalance(
            $recipient_type /* bank, ipn, wallet, prepaid */,
            $firstAccountNumber /* userAccount number that will deposit the amount on */,
            $amount,
            $firstAccountInstitution_id /* institution_id of the userAccount number that will deposit the amount on */
        );

        $transaction_id = $this->TransactionsModel->createTransaction(
            $user_id,
            $from_account,  // Assuming from_account is the source account ID
            $firstAccountNumber,      // The receiver (either account ID or IPN based on transfer_mode)
            $amount,
            $firstAccountInstitution_id,
            'Currency Exchange'  // Assuming transfer_mode represents the type (e.g., 'bank', 'wallet', etc.)
        );
    }

    public function PaymentsCTLR() {

              $user_id = $_GET['user_id'] ?? null;

              if (!$user_id) {
                  echo "User ID is required.";
                  return;
              }

              // Get form POST data
              $from_account = $_POST['from_account'] ?? null;
              $NonFinancialInstitution_id = $_POST['to_account'] ?? null;
              $amount = $_POST['amount'] ?? null;
              $transfer_mode = $_POST['transfer_mode'] ?? null;
              $Standing_order_date = $_POST['Standing_order_date'] ?? null;

//               $usersAccounts = $this->accountsModel->getLinkedAccounts($user_id);

              echo "<h3>Received Transfer Data:</h3>";
              echo "<pre>";
              print_r([
                  'user_id' => $user_id,
                  'from_account' => $from_account,
                  'NonFinancialInstitution_id' => $NonFinancialInstitution_id,
                  'amount' => $amount,
                  'transfer_mode' => $transfer_mode,
                  'Standing_order_date' => $Standing_order_date,
              ]);
              echo "</pre>";

              // Optional: Validate ownership of account
              $accountBelongs = $this->centralBankProxyController->AccountBelongsToUser($user_id, $from_account);
              if (!$accountBelongs) {
                  echo "<p style='color:red;'>Account does not belong to the user.</p>";
                  return;
              }

              $hasSufficientBalance = $this->AbstractTransactionsModel->hasSufficientBalance($from_account, $amount);
              if (!$hasSufficientBalance) {
                  echo "<p style='color:red;'>Account does not has Sufficient Balance.</p>";
                  return;
              }

              // Proceed with further logic like storing transaction or processing
              echo "<p style='color:green;'>Data is valid and ready for processing.</p>";
              $this->AbstractTransactionsModel->deductBalance($from_account, $amount, $user_id);


              $transaction_id = $this->TransactionsModel->createTransactionForRequests(
                  $user_id,
                  $from_account,  // Assuming from_account is the source account ID
                  $amount,
                  $NonFinancialInstitution_id,
                  'Bill Payments',
                  'completed'
              );
    }
}
?>