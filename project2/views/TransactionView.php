<?php
require_once 'models/AccountsModel.php';

class TransactionView {
    private $AccountsModel;

    public function __construct($db) {
        $this->AccountsModel = new AccountsModel($db);
    }

    public function renderTransactionsPage($type) {
        $user_id = $_GET["user_id"] ?? null;
        if (!$user_id) {
            echo "<p>User ID is missing.</p>";
            return;
        }

        if (!$type) {
            echo <<<HTML
            <div class="container">
                <a href="?route=payments&user_id={$user_id}">Make payments </a><br><br>
                <a href="?route=bankTransfer&user_id={$user_id}">Make a bank Transfer</a><br><br>
                <a href="?route=walletTransfer&user_id={$user_id}">Make a wallet Transfer</a><br><br>
                <a href="?route=ForeignExchange&user_id={$user_id}">Make a currency exchange</a>
            </div>
            HTML;
        } elseif ($type === "payments") {
            $this->renderPaymentsPage();
        } elseif ($type === "bankTransfer") {
             $this->renderBankTransferPage();
        } elseif ($type === "ForeignExchange") {
             $this->renderForeignExchangeFields();}
        elseif ($type === "requestMoney") {
             $this->renderRequestMoneyFields();
        } else {
             $this->renderWalletTransferPage();
        }
    }



public function renderRequestMoneyFields(){

 $user_id = $_GET["user_id"] ?? null;
    if (!$user_id) {
        echo "<p>User ID is missing.</p>";
        return;
    }

    $linkedAccounts = $this->AccountsModel->getLinkedAccounts($user_id);

    echo <<<HTML
    <h3>Money request </h3>
    <form method="POST" action="?route=RequestMoneyCTLR&user_id={$user_id}">
        <label for="RequestingWallet">From Wallet:</label>
        <select name="RequestingWallet" id="RequestingWallet" required>
    HTML;

    foreach ($linkedAccounts as $account) {
        if ($account['institution_type'] === 'wallet') {
            $accountId = htmlspecialchars($account['account_id']);
            $institutionName = htmlspecialchars($account['institution_name']);
            echo "<option value=\"$accountId\">$institutionName</option>";
        }
    }

    echo <<<HTML
        </select><br><br>

        <div id="receiver_ipn">
            <label for="sender_ipn">Sender IPN:</label>
            <input type="text" id="sender_ipn" name="sender_ipn"><br><br>
        </div>

        <label for="amount">Amount:</label>
        <input type="number" name="amount" id="amount" step="0.01" min="0.01" required><br><br>


        <button type="submit">Submit Transfer</button>
    </form>

    HTML;

}





public function renderPaymentsPage() {
    $user_id = $_GET["user_id"] ?? null;
    if (!$user_id) {
        echo "<p>User ID is missing.</p>";
        return;
    }

    // Get all institutions from the system
    $AllInstitutionsOnSystem = $this->AccountsModel->getAllInstitutionsFinancialOnSystem();
    $AllINonFinancialInstitutions = $this->AccountsModel->getAllInstitutionsNonFinancialOnSystem();

    if (empty($AllInstitutionsOnSystem)) {
        echo "<p style='color:red;'>No institutions found in database.</p>";
    }

    // Get linked accounts for the user
    $linkedAccounts = $this->AccountsModel->getLinkedAccounts($user_id);

    echo <<<HTML
    <h3>Payments</h3>
    <form method="POST" action="?route=PaymentsCTLR&user_id={$user_id}">
        <label for="from_account">From Account:</label>
        <select name="from_account" required>
HTML;

    // Loop through linked accounts and create options for "From Account"
    foreach ($linkedAccounts as $account) {
        if ($account['institution_type'] === 'bank') {
            $accountId = htmlspecialchars($account['account_id']);
            $institutionName = htmlspecialchars($account['institution_name']);
            echo "<option value=\"$accountId\">$institutionName</option>";
        }
    }

    echo <<<HTML
        </select><br><br>

        <label for="to_account">To Institution:</label>
        <select name="to_account" id="to_account" required>
HTML;

    // Loop through institutions and create options for "To Institution"
    foreach ($AllINonFinancialInstitutions as $institution) {
        $instId = htmlspecialchars($institution['institution_id']);
        $instName = htmlspecialchars($institution['institution_name']);
        $instType = htmlspecialchars($institution['type']);
        echo "<option value=\"$instId\" class=\"$instType\">$instName</option>";
    }

    echo <<<HTML
        </select><br><br>

        <label>Amount:</label>
        <input type="number" name="amount" step="0.01" min="0.01" required><br><br>

        <label for="transfer_mode">Transfer Mode:</label>
        <select name="transfer_mode" id="transfer_mode" onchange="toggleSplitInput()">
            <option value="Nothing">No Standing Order</option>
            <option value="Standing_order">Standing Order</option>
        </select><br><br>

        <div id="Standing_order" style="display:none;">
            <label>Specify Date:</label>
            <input type="date" name="Standing_order_date">
        </div><br>

        <button type="submit">Submit Transfer</button>
    </form>

    <script>
    function toggleSplitInput() {
        const mode = document.getElementById("transfer_mode").value;
        document.getElementById("Standing_order").style.display = (mode === "Standing_order") ? "block" : "none";
    }
    </script>
HTML;
}
public function renderBankTransferPage() {
    $user_id = $_GET["user_id"] ?? null;
        if (!$user_id) {
            echo "<p>User ID is missing.</p>";
            return;
        }

        // Get all institutions from the system
        $AllInstitutionsOnSystem = $this->AccountsModel->getAllInstitutionsFinancialOnSystem();

        if (empty($AllInstitutionsOnSystem)) {
            echo "<p style='color:red;'>No institutions found in database.</p>";
        }


        // Get linked accounts for the user
        $linkedAccounts = $this->AccountsModel->getLinkedAccounts($user_id);

        echo <<<HTML
        <h3>Bank Transfer</h3>
        <form method="POST" action="?route=BankTransactionCTLR&user_id={$user_id}">
            <label for="from_account">From Account:</label>
            <select name="from_account" required>
        HTML;

        // Loop through linked accounts and create options for "From Account"
        foreach ($linkedAccounts as $account) {
            if ($account['institution_type'] === 'bank') {
                $accountId = htmlspecialchars($account['account_id']);
                $institutionName = htmlspecialchars($account['institution_name']);
                echo "<option value=\"$accountId\">$institutionName</option>";
            }
        }

        echo <<<HTML
            </select><br><br>

            <label for="recipient_type">Recipient Type:</label>
            <select name="recipient_type" id="recipient_type" onchange="toggleRecipientInput();" required>
                <option value="IPN">IPN</option>
                <option value="bank">Bank Number</option>
                <option value="wallet">Wallet Number</option>
                <option value="prepaidCard">Prepaid Number</option>
            </select><br><br>

            <div id="IPN_input" style="display:block;">
                <label>Receiver IPN:</label>
                <input type="text" name="receiver_ipn" />
            </div>

            <div id="bank_input" style="display:none;">
                <label>Receiver Bank Number:</label>
                <input type="text" name="receiver_bank_number" />
            </div><br>

            <div id="wallet_input" style="display:none;">
                <label>Receiver Wallet Number:</label>
                <input type="text" name="receiver_wallet_number" />
            </div><br>

            <div id="prepaidCard_input" style="display:none;">
                <label>Receiver Prepaid Number:</label>
                <input type="text" name="receiver_prepaid_number" />
            </div><br>

            <label for="to_account">To Institution:</label>
            <select name="to_account" id="to_account" required>
        HTML;

        // Loop through institutions and create options for "To Institution"
        foreach ($AllInstitutionsOnSystem as $institution) {
            $instId = htmlspecialchars($institution['institution_id']);
            $instName = htmlspecialchars($institution['institution_name']);
            $instType = htmlspecialchars($institution['type']);
            echo "<option value=\"$instId\" class=\"$instType\">$instName</option>";
        }

        echo <<<HTML
            </select><br><br>

            <label>Amount:</label>
            <input type="number" name="amount" step="0.01" required><br><br>

            <label for="transfer_mode">Transfer Mode:</label>
            <select name="transfer_mode" id="transfer_mode" onchange="toggleSplitInput()">
                <option value="bulk">Bulk</option>
                <option value="split">Split</option>
            </select><br><br>

            <div id="split_percentage" style="display:none;">
                <label>Split Percentage (%):</label>
                <input type="number" name="split_percentage" min="0" max="100">
            </div><br>

            <button type="submit">Submit Transfer</button>
        </form>

        <script>
        function toggleRecipientInput() {
            const type = document.getElementById("recipient_type").value;
            const sections = ['IPN', 'bank', 'wallet', 'prepaidCard'];

            sections.forEach(t => {
                document.getElementById(t + '_input').style.display = (t === type) ? 'block' : 'none';
            });
        }

        function toggleSplitInput() {
            const mode = document.getElementById("transfer_mode").value;
            document.getElementById("split_percentage").style.display = (mode === "split") ? "block" : "none";
        }

        // Initialize recipient filter on page load
        window.onload = function() {
            toggleRecipientInput(); // Display correct recipient input based on default recipient type
        };
        </script>
        HTML;
}

public function renderWalletTransferPage() {
    $user_id = $_GET["user_id"] ?? null;
       if (!$user_id) {
           echo "<p>User ID is missing.</p>";
           return;
       }

       $linkedAccounts = $this->AccountsModel->getLinkedAccounts($user_id);
       $AllInstitutionsOnSystem = $this->AccountsModel->getAllInstitutionsFinancialOnSystem();

       $safeUserId = htmlspecialchars($user_id);

       echo <<<HTML
       <h3>Wallet Transfer</h3>
       <form method="POST" action="?route=WalletTransactionCTLR&user_id={$safeUserId}">
           <label for="from_account">From Wallet:</label>
           <select name="from_account" id="from_account" required>
       HTML;

       foreach ($linkedAccounts as $account) {
           if ($account['institution_type'] === 'wallet') {
               $accountId = htmlspecialchars($account['account_id']);
               $institutionName = htmlspecialchars($account['institution_name']);
               echo "<option value=\"$accountId\">$institutionName</option>";
           }
       }

       echo <<<HTML
           </select><br><br>

           <label for="recipient_type">Recipient Type:</label>
           <select name="recipient_type" id="recipient_type" onchange="toggleRecipientInput()" required>
               <option value="">-- Select --</option>
               <option value="ipn">IPN</option>
               <option value="wallet">Wallet Number</option>
               <option value="bank">Bank Number</option>
               <option value="prepaid">Prepaid</option>
           </select><br><br>

           <div id="receiver_ipn" style="display:none;">
               <label for="ipn_input">Receiver IPN:</label>
               <input type="text" id="ipn_input" name="receiver_ipn"><br><br>
           </div>

           <div id="receiver_wallet" style="display:none;">
               <label for="wallet_input">Receiver Wallet Number:</label>
               <input type="text" id="wallet_input" name="receiver_wallet"><br><br>
           </div>

           <div id="receiver_bank" style="display:none;">
               <label for="bank_input">Receiver Bank Number:</label>
               <input type="text" id="bank_input" name="receiver_bank"><br><br>
           </div>

           <div id="receiver_prepaid" style="display:none;">
               <label for="prepaid_input">Receiver Prepaid Number:</label>
               <input type="text" id="prepaid_input" name="receiver_prepaid"><br><br>
           </div>

           <label for="to_account">To Institution:</label>
           <select name="to_account" id="to_account" required>
       HTML;

       foreach ($AllInstitutionsOnSystem as $institution) {
           $instId = htmlspecialchars($institution['institution_id']);
           $instName = htmlspecialchars($institution['institution_name']);
           $instType = htmlspecialchars($institution['type']);
           echo "<option value=\"$instId\" class=\"$instType\">$instName</option>";
       }

       echo <<<HTML
           </select><br><br>

           <label for="amount">Amount:</label>
           <input type="number" name="amount" id="amount" step="0.01" min="0.01" required><br><br>

           <label for="transfer_mode">Transfer Mode:</label>
           <select name="transfer_mode" id="transfer_mode" onchange="toggleSplitInput()">
               <option value="bulk">Bulk</option>
               <option value="split">Split</option>
           </select><br><br>

           <div id="split_percentage" style="display:none;">
               <label for="split_input">Split Percentage (%):</label>
               <input type="number" name="split_percentage" id="split_input" min="0" max="100">
           </div><br>

           <button type="submit">Submit Transfer</button>
       </form>

       <script>
       function toggleRecipientInput() {
           const type = document.getElementById("recipient_type").value;
           const sections = ['ipn', 'wallet', 'bank', 'prepaid'];

           sections.forEach(t => {
               const div = document.getElementById('receiver_' + t);
               const input = div.querySelector('input');
               if (t === type) {
                   div.style.display = 'block';
                   input.required = true;
               } else {
                   div.style.display = 'none';
                   input.required = false;
               }
           });
       }

       function toggleSplitInput() {
           const mode = document.getElementById("transfer_mode").value;
           document.getElementById("split_percentage").style.display = (mode === "split") ? "block" : "none";
       }
       </script>
       HTML;
}



private function renderForeignExchangeFields() {
    $user_id = $_GET["user_id"] ?? null;
    if (!$user_id) {
        echo "<p>User ID is missing.</p>";
        return;
    }

    $linkedAccounts = $this->AccountsModel->getLinkedAccounts($user_id);

    echo <<<HTML
    <h3>Foreign Exchange</h3>
    <form method="POST" action="?route=ForeignExchangeCTLR&user_id={$user_id}">
        <label for="from_account">From Bank Account:</label>
        <select name="from_account" required>
    HTML;

    foreach ($linkedAccounts as $account) {
        if ($account['institution_type'] === 'bank') {
            $accountId = htmlspecialchars($account['account_id']);
            $institutionName = htmlspecialchars($account['institution_name']);
            echo "<option value=\"$accountId\">$institutionName</option>";
        }
    }

    echo <<<HTML
        </select><br><br>

        <label for="from_currency">From Currency:</label>
        <input type="text" name="from_currency" placeholder="e.g., USD" required><br><br>

        <label for="to_currency">To Currency:</label>
        <input type="text" name="to_currency" placeholder="e.g., EUR" required><br><br>

        <label for="amount">Amount:</label>
        <input type="number" name="amount" step="0.01" required><br><br>

        <button type="submit">Submit Exchange</button>
    </form>
    HTML;
}

}
