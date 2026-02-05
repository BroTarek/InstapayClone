<?php

class AddAccountView {
    private $AccountsModel;

    public function __construct($db) {
        $this->AccountsModel = new AccountsModel($db);
    }

    public function renderAddAccountForm() {
        $user_id=$_GET["user_id"];
        $AllInstitutionsOnSystem = $this->AccountsModel->getAllInstitutionsFinancialOnSystem();

        echo '<div class="container">
            <form action="?route=AddFinancialAccount&user_id=' . $user_id . '" method="POST">

                <div class="form-group">
                    <label for="institution_id">Choose Institution:</label>
                    <select name="institution_id" class="form-control" required>';

        foreach ($AllInstitutionsOnSystem as $institution) {
            $id = htmlspecialchars($institution['institution_id']);
            $name = htmlspecialchars($institution['institution_name']);
            echo "<option value=\"$id\">$name</option>";
        }

        echo '</select>
                </div>

                <div class="form-group">
                    <label>Account Number:</label>
                    <input type="text" name="account_number" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Registered Phone:</label>
                    <input type="text" name="registered_phone" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Currency:</label>
                    <input type="text" name="currency" required class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Add Account</button>
            </form>
        </div>';
    }
}
