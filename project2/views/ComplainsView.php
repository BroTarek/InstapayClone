<?php
require_once 'models/ComplainsModel.php';
class ComplainsView {
    private $complainsModel;

    public function __construct($db) {
        $this->complainsModel = new ComplainsModel($db);
    }

    public function renderComplainsPage() {
        $user_id = $_GET["user_id"] ?? null;
        if (!$user_id) {
            echo "<p>User ID is missing.</p>";
            return;
        }

        $success = $_GET['success'] ?? false;
        if ($success) {
            echo '<div class="alert alert-success">Complaint submitted successfully!</div>';
        }

        echo <<<HTML
        <div class="complaints-container">
            <h3>Your Complaints</h3>

            <div class="new-complaint">
                <h4>Submit New Complaint</h4>
                <form method="POST" action="?route=MakeAComplainController&user_id={$user_id}">
                    <div class="form-group">
                        <label for="TransactionID">Transaction ID:</label>
                        <input type="text" name="TransactionID" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="ComplainsInput">Complaint Details:</label>
                        <textarea name="ComplainsInput" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Complaint</button>
                </form>
            </div>

            <div class="previous-complaints">
                <h4>Your Previous Complaints</h4>
                {$this->renderUserComplaints($user_id)}
            </div>
        </div>
        HTML;
    }

    private function renderUserComplaints($user_id) {
        $complaints = $this->complainsModel->getComplainsByUser($user_id);

        if (empty($complaints)) {
            return '<p>No previous complaints found.</p>';
        }

        $html = '<ul class="complaints-list">';
        foreach ($complaints as $complaint) {
            $html .= sprintf(
                '<li><strong>Transaction ID:</strong> %s <br><strong>Complaint:</strong> %s</li>',
                htmlspecialchars($complaint['transaction_id']),
                htmlspecialchars($complaint['Complain'])
            );
        }
        $html .= '</ul>';

        return $html;
    }
}

?>