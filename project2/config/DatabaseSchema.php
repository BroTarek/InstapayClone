<?php
// database.php

try {
    $db = new PDO('sqlite:' . dirname(__DIR__) . '/instapay.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create tables
    $db->exec("CREATE TABLE IF NOT EXISTS users (
                   user_id INTEGER PRIMARY KEY AUTOINCREMENT,
                   name TEXT NOT NULL,
                   phone_number TEXT,
                   SSN TEXT,
                   IPN TEXT,
                   OTP INTEGER,
                   expires_at DATETIME,
                   email TEXT,
                   pass TEXT,
                   role TEXT CHECK(role IN ('normal User', 'telecomCompany', 'insuranceCompany')) NOT NULL DEFAULT 'normal User',
                   profile_picture TEXT,
                   is_verified BOOLEAN NOT NULL DEFAULT FALSE,
                   verified_at DATETIME,
                   created_at DATETIME DEFAULT CURRENT_TIMESTAMP
               );");

    $db->exec("CREATE TABLE IF NOT EXISTS institutions (
        institution_id INTEGER PRIMARY KEY,
        institution_name TEXT NOT NULL,
        type TEXT CHECK(type IN ('bank', 'wallet', 'prepaidCard', 'others')) NOT NULL
    );");
     $db->exec("CREATE TABLE IF NOT EXISTS NonFinancialInstitutions (
         NonFinancialInstitutions_id INTEGER PRIMARY KEY,
         NonFinancialInstitutions_name TEXT NOT NULL,
         type TEXT CHECK(
         type IN ('telecomCompany', 'RentAgency', 'InsuranceInstitute', 'Charity' ,
          'ElectricInstitutions' , 'GasInstitutions')) NOT NULL
     );");$stmt = $db->prepare("INSERT OR IGNORE INTO NonFinancialInstitutions
              (NonFinancialInstitutions_id, NonFinancialInstitutions_name, type) VALUES
              (:id1, :name1, :type1),
              (:id2, :name2, :type2),
              (:id3, :name3, :type3),
              (:id4, :name4, :type4),
              (:id5, :name5, :type5),
              (:id6, :name6, :type6),
              (:id7, :name7, :type7),
              (:id8, :name8, :type8),
              (:id9, :name9, :type9),
              (:id10, :name10, :type10)
          ");

          $stmt->execute([
              ':id1' => 1, ':name1' => 'WE Telecom', ':type1' => 'telecomCompany',
              ':id2' => 2, ':name2' => 'Orange Telecom', ':type2' => 'telecomCompany',
              ':id3' => 3, ':name3' => 'Vodafone Telecom', ':type3' => 'telecomCompany',
              ':id4' => 4, ':name4' => 'Etisalat Telecom', ':type4' => 'telecomCompany',
              ':id5' => 5, ':name5' => '57357', ':type5' => 'Charity',
              ':id6' => 6, ':name6' => 'Ahl Misr', ':type6' => 'Charity',
              ':id7' => 7, ':name7' => 'Hamada Rental', ':type7' => 'RentAgency',
              ':id8' => 8, ':name8' => 'على الله للتأمينات', ':type8' => 'InsuranceInstitute',
              ':id9' => 9, ':name9' => 'كهربت بلدكم', ':type9' => 'ElectricInstitutions',
              ':id10' => 10, ':name10' => 'غاز بلدنا', ':type10' => 'GasInstitutions'
          ]);

$db->exec("
    CREATE TABLE IF NOT EXISTS Complains (
        ComplainID INTEGER PRIMARY KEY AUTOINCREMENT,
        transaction_id TEXT,
        ComplainerID INTEGER NOT NULL,
        Complain TEXT,
        FOREIGN KEY (ComplainerID) REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE,
        FOREIGN KEY (transaction_id) REFERENCES transactions(transaction_id) ON DELETE CASCADE ON UPDATE CASCADE
    );"); // ✅ This closing ) was missing

    $db->exec("CREATE TABLE IF NOT EXISTS accounts (
                   account_id TEXT PRIMARY KEY,
                   institution_id INTEGER NOT NULL,
                   account_number TEXT NOT NULL,
                   registered_phone TEXT,
                   balance REAL,
                   currency TEXT NOT NULL,
                   is_active BOOLEAN NOT NULL,
                   FOREIGN KEY (institution_id) REFERENCES institutions(institution_id),
                   UNIQUE (institution_id, account_number)
    );");

    $db->exec("CREATE TABLE IF NOT EXISTS account_user_mappings (
                   mapping_id TEXT PRIMARY KEY,
                   user_id INTEGER NOT NULL,
                   account_id TEXT NOT NULL,
                   institution_id INTEGER NOT NULL,
                   is_primary BOOLEAN,
                   created_at DATETIME NOT NULL,
                   FOREIGN KEY (user_id) REFERENCES users(user_id),
                   FOREIGN KEY (account_id) REFERENCES accounts(account_id),
                   FOREIGN KEY (institution_id) REFERENCES institutions(institution_id),
                   UNIQUE (user_id, institution_id)
               );");

    $db->exec("CREATE TABLE IF NOT EXISTS transactions (
        transaction_id TEXT PRIMARY KEY,
        user_id INTEGER NOT NULL,
        source_account TEXT NOT NULL,
        dest_type TEXT NOT NULL,
        dest_institution INTEGER,
        dest_account TEXT NOT NULL,
        amount REAL NOT NULL,
        category TEXT,
        status TEXT CHECK(status IN ('completed', 'pending', 'failed')) NOT NULL,
        timestamp DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (source_account) REFERENCES accounts(account_id),
        FOREIGN KEY (dest_account) REFERENCES accounts(account_number),
        FOREIGN KEY (dest_institution) REFERENCES institutions(institution_id)
    );");

    // Insert initial institution data
    $stmt = $db->prepare("INSERT OR IGNORE INTO institutions (institution_id, institution_name, type) VALUES
        (:id1, :name1, :type1),
        (:id2, :name2, :type2),
        (:id3, :name3, :type3),
        (:id4, :name4, :type4),
        (:id5, :name5, :type5),
        (:id6, :name6, :type6),
        (:id7, :name7, :type7),
        (:id8, :name8, :type8)
        ,(:id9, :name9, :type9),
        (:id10, :name10, :type10),
        (:id11, :name11, :type11),
        (:id12, :name12, :type12)
    ");

    $stmt->execute([
        ':id1' => 1, ':name1' => 'Al-Ahly Bank', ':type1' => 'bank',
        ':id2' => 2, ':name2' => 'Bank of Cairo', ':type2' => 'bank',
        ':id3' => 3, ':name3' => 'Vodafone Cash', ':type3' => 'wallet',
        ':id4' => 4, ':name4' => 'Etisalat Cash', ':type4' => 'wallet',
        ':id5' => 5, ':name5' => 'Orange Cash', ':type5' => 'wallet',
        ':id6' => 6, ':name6' => 'Bank of Alex', ':type6' => 'bank',
        ':id7' => 7, ':name7' => 'Bank of Egypt', ':type7' => 'bank',
        ':id8' => 8, ':name8' => 'Mizza', ':type8' => 'prepaidCard'

        ,':id9' => 9, ':name9' => 'WE Telecom', ':type9' => 'others',
        ':id10' => 10, ':name10' => 'Allianz Insurance', ':type10' => 'others',
        ':id11' => 11, ':name11' => 'Electric Co.', ':type11' => 'others',
        ':id12' => 12, ':name12' => 'Rental Agency', ':type12' => 'others'
    ]);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>