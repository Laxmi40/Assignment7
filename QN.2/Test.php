<?php
require_once "Bank_account.php";
$account = new BankAccount("ACC12345", "Laxmi Kumari", 5000, 1234);

// Deposits
$account->deposit(2000);
$account->deposit(1500);

// Withdrawals
$account->withdraw(3000, 1234);
$account->withdraw(2000, 1111); // Wrong PIN

// Balance check
echo "<br>Current Balance: Rs. " . $account->getBalance(1234) . "<br><br>";

// Change PIN
$account->changePin(1234, 4321);

// Another withdrawal with new PIN
$account->withdraw(1000, 4321);

// Show transaction history
$account->showTransactionHistory();
?>
