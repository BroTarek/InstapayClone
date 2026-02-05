<?php
// Initialize the database connection
require_once 'config/DatabaseSchema.php'; // Initializes $db (PDO)
require_once 'autoloader.php';


// Determine the requested route
$route = $_GET['route'] ?? 'home';

// Handle special case for updateProfile
if ($route === 'UsersController' && ($_GET['action'] ?? null) === 'updateProfile') {
    $controller = new UsersController($db);
    $controller->updateProfile();
    exit;
}



// Routing logic
switch ($route) {
    case 'registerAS':
        $whoAreYouView = new WhoAreYouView($db);
        $whoAreYouView->renderRoleSelectionPage();
        break;

    case 'transitionsPage':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage(null);
        break;

    case 'bankTransfer':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage("bankTransfer");
        break;
    case 'requestMoney':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage("requestMoney");
        break;

    case 'ForeignExchange':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage("ForeignExchange");
        break;

    case 'payments':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage("payments");
        break;

    case 'walletTransfer':
        $TransactionView = new TransactionView($db);
        $TransactionView->renderTransactionsPage("walletTransfer");
        break;

    case 'PaymentsCTLR':
        $TransactionController = new TransactionController($db);
        $TransactionController->PaymentsCTLR();
        break;

    case 'BankTransactionCTLR':
        $TransactionController = new TransactionController($db);
        $TransactionController->BankTransactionCTLR();
        break;

    case 'WalletTransactionCTLR':
        $TransactionController = new TransactionController($db);
        $TransactionController->WalletTransactionCTLR();
        break;

    case 'ForeignExchangeCTLR':
        $TransactionController = new TransactionController($db);
        $TransactionController->ForeignExchangeCTLR();
        break;

    case 'RequestMoneyCTLR':
        $TransactionController = new TransactionController($db);
        $TransactionController->RequestMoneyCTLR();
        break;

    case 'registerAsUser':
    case 'registerAsSystemOP':
    case 'registerAsInstitution':
        $whoAreYouController = new WhoAreYouController($db);
        $whoAreYouController->register();
        break;

    case 'registerUser':
        $usersController = new UsersController($db);
        $usersController->register();
        break;

    case 'ValidationController':
        $validationController = new ValidationController($db);
        $validationController->validation();
        break;

    case 'OTPController':
        $otpController = new OTPController($db);
        $otpController->OTPFormController();
        break;

    case 'AddFinancialAccount':
        $accountsController = new AccountsController($db);
        $accountsController->AddAccountFormController();
        break;

    case 'MakeAComplainController':
        $ComplainsController = new ComplainsController($db);
        $ComplainsController->ComplainsCTLR();
        break;

    case 'MakeAComplainView':
        $ComplainsView = new ComplainsView($db);
        $ComplainsView->renderComplainsPage();
        break;

    case 'SystemOpsView':
        $SystemOpsView = new SystemOpsView($db);
        $SystemOpsView->renderSystemOpsPage();
        break;
    case 'ManageNonFinancialInstitutions':
        $ManageNonFinancialInstitutions = new ManageNonFinancialInstitutions($db);
        $ManageNonFinancialInstitutions->renderManageNonFinancialInstitutions();
        break;
    case 'ManageFinancialInstitutions':
        $ManageFinancialInstitutions = new ManageFinancialInstitutions($db);
        $ManageFinancialInstitutions->renderManageFinancialInstitutions();
        break;
    case 'SystemRules':
        $SystemRulesView = new SystemRulesView();
        $SystemRulesView->SystemRules();
        break;

    case 'ResolveComplaintView':
        $ResolveComplaintView = new ResolveComplaintView($db);
        $ResolveComplaintView->renderResolutionPage();
        break;

    case 'ResolveComplaintAction':
        $ResolveComplaintController = new ResolveComplaintController($db);
        $ResolveComplaintController->handleComplaintResolution();
        break;

    default:
        $home = new Home($db);
        $home->handleActions();
        $home->renderHomePage();
        break;
}