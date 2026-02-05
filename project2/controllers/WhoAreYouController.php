<?php
require_once 'views/UserView.php';
// require_once 'SystemOPView.php';
// require_once 'InstitutionView.php';

class WhoAreYouController {
    private $db;
    private $UserView;
    private $SystemOPView;
    private $InstitutionView;

    public function __construct($db) {
        $this->db = $db;
        $this->UserView = new UserView();
        $this->SystemOPView = new SystemOPView();
        $this->InstitutionView = new InstitutionView();
    }

    public function register() {
        $role = $_GET['role'] ?? '';

        if ($role == "SystemOP") {
            $this->SystemOPView->renderRegistrationForm();
        } else if ($role == "Institution") {
            $this->InstitutionView->renderRegistrationForm();
        } else if ($role == "User") {
            $this->UserView->renderRegistrationForm();
        } else {
            echo "Invalid role selected.";
        }
    }
}
?>
