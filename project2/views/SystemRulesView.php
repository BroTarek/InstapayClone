<?php
class SystemRulesView {
    public function __construct() {}

    public function SystemRules() {
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Instapay Rules</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            color: #444;
            white-space: pre-wrap;
        }

        textarea {
            font-size: 16px;
            line-height: 1.6;
            width: 100%;
            height: 250px;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: vertical;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Instapay System Rules</h2>

        <div id="rulesDisplay">
            <p id="rulesText"></p>
        </div>

        <div id="rulesEditor" style="display: none;">
            <textarea id="rulesTextarea"></textarea>
        </div>

        <button id="editBtn">Update Rules</button>
        <button id="saveBtn" style="display: none;">Save</button>

        <script>
            const defaultRules = `1. Users must register using valid personal or business identification.
2. Linked bank accounts must be verified before initiating transactions.
3. Instapay does not support international transfers.
4. All transfers are final and non-reversible once confirmed.
5. Users are responsible for maintaining the confidentiality of their credentials.
6. Suspicious or fraudulent activity may result in account suspension.
7. Instapay may update these rules at any time; users will be notified accordingly.`;

            const editBtn = document.getElementById('editBtn');
            const saveBtn = document.getElementById('saveBtn');
            const rulesText = document.getElementById('rulesText');
            const rulesDisplay = document.getElementById('rulesDisplay');
            const rulesEditor = document.getElementById('rulesEditor');
            const rulesTextarea = document.getElementById('rulesTextarea');

            // Load saved rules or fallback to default
            const savedRules = localStorage.getItem('instapayRules');
            rulesText.textContent = savedRules || defaultRules;

            editBtn.addEventListener('click', () => {
                rulesTextarea.value = rulesText.textContent.trim();
                rulesDisplay.style.display = 'none';
                rulesEditor.style.display = 'block';
                editBtn.style.display = 'none';
                saveBtn.style.display = 'inline-block';
            });

            saveBtn.addEventListener('click', () => {
                const updatedRules = rulesTextarea.value.trim();
                rulesText.textContent = updatedRules;
                localStorage.setItem('instapayRules', updatedRules);
                rulesDisplay.style.display = 'block';
                rulesEditor.style.display = 'none';
                editBtn.style.display = 'inline-block';
                saveBtn.style.display = 'none';
            });
        </script>
    </div>
</body>
</html>
HTML;
    }
}
?>
