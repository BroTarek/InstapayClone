<?php
// WhoAreYouView.php

class WhoAreYouView {
    public function renderHeader($title) {
        echo "<html><head><title>$title</title></head><body>";
    }

    public function renderFooter() {
        echo "</body></html>";
    }

    public function renderRoleSelectionPage() {
        $this->renderHeader("Select Role");
        echo <<<HTML
        <style>
            .role-container {
                display: flex;
                justify-content: center;
                gap: 30px;
                margin-top: 100px;
            }
            .role-box {
                width: 200px;
                height: 150px;
                background-color: #f0f0f0;
                border: 2px solid #007bff;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5em;
                font-weight: bold;
                cursor: pointer;
                transition: background-color 0.3s, transform 0.3s;
                text-decoration: none;
                color: black;
            }
            .role-box:hover {
                background-color: #007bff;
                color: white;
                transform: scale(1.05);
            }
        </style>

        <div class="role-container">
            <a href="?route=registerAsUser&role=User" class="role-box">User</a>
            <a href="?route=registerAsInstitution&role=Institution" class="role-box">Institution</a>
            <a href="?route=registerAsSystemOP&role=SystemOP" class="role-box">SystemOps</a>
        </div>
        HTML;
        $this->renderFooter();
    }
}
?>
