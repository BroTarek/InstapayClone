# InstaPay - Digital Payment Platform

InstaPay is a PHP-based digital payment simulation platform that allows users to perform various financial transactions, manage accounts across different institutions, and handle complaints. The project follows a structured **Model-View-Controller (MVC)** architecture and uses **SQLite** for data persistence.

## 🚀 Key Features

- **User Roles**: Support for Normal Users, Telecom Companies, and Insurance Companies.
- **Account Management**: Add and manage financial accounts (Banks, Wallets, Prepaid Cards).
- **Transactions**:
  - Bank Transfers
  - Wallet Transfers
  - Bill Payments (Telecom, Utilities, etc.)
  - Foreign Exchange
  - Request Money
- **Security**: Integrated OTP (One-Time Password) verification system.
- **Complaints System**: Users can file complaints regarding transactions, which can then be resolved by System Operators.
- **System Operations**: Specialized views for managing financial and non-financial institutions.

## 🏗️ Architecture

The project is built using a custom MVC pattern to separate concerns and improve maintainability.

### Project Structure
```
project2/
├── controllers/       # Business logic and request handling
├── models/            # Data access and database interactions
├── views/             # UI components and page templates
├── uploads/           # User-uploaded files (e.g., profile pictures)
├── DatabaseSchema.php # Database initialization and schema definition
├── instapay.db        # SQLite database file
└── index.php          # Main entry point and router
```

### MVC Flow
1. **Router (`index.php`)**: Processes incoming requests via the `route` GET parameter and dispatches them to the appropriate controller.
2. **Controllers**: Handle user input, interact with models, and prepare data for the views.
3. **Models**: Execute SQL queries against the SQLite database.
4. **Views**: Render the final HTML sent to the user's browser.

### Class Diagram (High-Level)
```mermaid
graph TD
    User((User)) -->|Browser Request| Router[index.php]
    Router -->|Dispatch| Controller[Controllers]
    Controller -->|Use| Model[Models]
    Model -->|Query| DB[(instapay.db)]
    Controller -->|Render| View[Views]
    View -->|HTML Response| User
```

## 🗄️ Database Schema

The database consists of several interconnected tables:
- **users**: Stores user profiles, credentials, and verification status.
- **institutions**: Lists financial institutions (Banks, Wallets).
- **NonFinancialInstitutions**: Lists companies for utility/bill payments.
- **accounts**: Stores financial account details and balances.
- **account_user_mappings**: Links users to their financial accounts.
- **transactions**: Records all financial movements.
- **Complains**: Tracks user issues and their resolutions.

## 🛠️ Technologies Used

- **Backend**: PHP 7.x/8.x
- **Database**: SQLite (via PDO)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript (embedded in Views)
- **Diagrams**: Mermaid.js (for documentation)

## 🏃 Getting Started

1. **Prerequisites**: Ensure you have PHP installed on your machine.
2. **Serve the project**:
   Navigate to the `project2` directory and run:
   ```bash
   php -S localhost:8000
   ```
3. **Access the App**: Open your browser and go to `http://localhost:8000`.
4. **Initial Setup**: The database (`instapay.db`) is automatically initialized by `DatabaseSchema.php` on the first run.

---
*Created by Antigravity AI*
