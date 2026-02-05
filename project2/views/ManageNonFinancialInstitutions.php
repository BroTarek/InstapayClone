<?php
require_once 'models/SystemOpsModel.php';

class ManageNonFinancialInstitutions {
    private $db;
    private $systemOpsModel;

    public function __construct($db) {
        $this->db = $db;
        $this->systemOpsModel = new SystemOpsModel($db);
    }

    public function renderManageNonFinancialInstitutions() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['type'])) {
            $name = trim($_POST['name']);
            $type = trim($_POST['type']);

            if (!empty($name) && !empty($type)) {
                $this->systemOpsModel->addNonFinancialInstitution($name, $type);
                header("Location: ?route=ManageNonFinancialInstitutions&success=1");
                exit;
            } else {
                echo "<div class='alert alert-danger'>Both fields are required.</div>";
            }
        }

        // Fetch institutions
        $NonFinancialInstitutions_id = $_GET['NonFinancialInstitutions_id'] ?? 1000000;
        $institutions = $this->systemOpsModel->getAllNonFinancialInstitutions($NonFinancialInstitutions_id);

        // Start rendering the page
        echo <<<HTML
        <head>
            <style>
                /* Container styling */
                .container {
                    max-width: 800px;
                    margin: 40px auto;
                    padding: 20px;
                    font-family: Arial, sans-serif;
                }

                /* Heading */
                .container h2 {
                    text-align: center;
                    margin-bottom: 20px;
                }

                /* Form styles */
                form {
                    display: flex;
                    gap: 10px;
                    flex-wrap: wrap;
                    margin-bottom: 20px;
                }

                form input[type="text"] {
                    flex: 1;
                    padding: 10px;
                    font-size: 14px;
                    border: 1px solid #ccc;
                    border-radius: 4px;
                }

                form button {
                    padding: 10px 20px;
                    background-color: #28a745;
                    border: none;
                    color: white;
                    font-weight: bold;
                    border-radius: 4px;
                    cursor: pointer;
                }

                form button:hover {
                    background-color: #218838;
                }

                /* Alert boxes */
                .alert {
                    padding: 10px;
                    border-radius: 4px;
                    margin-bottom: 15px;
                }

                .alert-success {
                    background-color: #d4edda;
                    color: #155724;
                    border: 1px solid #c3e6cb;
                }

                .alert-danger {
                    background-color: #f8d7da;
                    color: #721c24;
                    border: 1px solid #f5c6cb;
                }

                /* Table styles */
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }

                table th, table td {
                    padding: 12px;
                    border: 1px solid #ddd;
                    text-align: left;
                }

                table th {
                    background-color: #f2f2f2;
                }

                table tr:nth-child(even) {
                    background-color: #fafafa;
                }

                table a {
                    color: #dc3545;
                    text-decoration: none;
                    font-weight: bold;
                }

                table a:hover {
                    text-decoration: underline;
                }
            </style>
        </head>
        <div class="container">
            <h2>Manage Non-Financial Institutions</h2>

            <form method="POST">
                <input type="text" name="name" placeholder="Institution Name" required>
                <input type="text" name="type" placeholder="Type" required>
                <button type="submit">Add Institution</button>
            </form>
        HTML;

        // Display success message if institution was removed
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">Institution removed successfully.</div>';
        }

        // Check if there are any non-financial institutions to display
        if (!empty($institutions)) {
            echo "
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>";

            // Loop through institutions and display them in a table
            foreach ($institutions as $institution) {
                $id = htmlspecialchars($institution['NonFinancialInstitutions_id']);
                $name = htmlspecialchars($institution['NonFinancialInstitutions_name']);
                $type = htmlspecialchars($institution['type']);

                echo "<tr>
                        <td>{$id}</td>
                        <td>{$name}</td>
                        <td>{$type}</td>
                        <td>
                            <a href='?route=ManageNonFinancialInstitutions&action=removeInstitution&NonFinancialInstitutions_id={$id}'>Remove</a>
                        </td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No non-financial institutions found.</p>";
        }

        echo "</div>";
    }
}
