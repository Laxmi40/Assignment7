<?php
//require_once "Bank_account.php";
class BankAccount {
    // Private properties (Encapsulation)
    private $accountNumber;
    private $accountHolder;
    private $balance;
    private $pin;
    private $transactionHistory = [];

    // Constructor
    public function __construct($accountNumber, $accountHolder, $balance, $pin) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
        $this->pin = $pin;

        $this->transactionHistory[] = "Account created with balance: Rs. $balance";
    }

    // Deposit money
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            $this->transactionHistory[] = "Deposited: Rs. $amount";
            echo "Deposit successful: Rs. $amount<br>";
        } else {
            echo "Invalid deposit amount<br>";
        }
    }

    // Withdraw money (PIN required)
    public function withdraw($amount, $pin) {
        if ($pin !== $this->pin) {
            echo "Incorrect PIN. Withdrawal failed<br>";
            return;
        }

        if ($amount > $this->balance) {
            echo "Insufficient balance<br>";
            return;
        }

        $this->balance -= $amount;
        $this->transactionHistory[] = "Withdrawn: Rs. $amount";
        echo "Withdrawal successful: Rs. $amount<br>";
    }

    // Get balance (PIN required)
    public function getBalance($pin) {
        if ($pin === $this->pin) {
            return $this->balance;
        } else {
            return "Incorrect PIN";
        }
    }

    // Change PIN
    public function changePin($oldPin, $newPin) {
        if ($oldPin === $this->pin) {
            $this->pin = $newPin;
            $this->transactionHistory[] = "PIN changed successfully";
            echo "PIN changed successfully<br>";
        } else {
            echo "Incorrect old PIN. PIN change failed<br>";
        }
    }

    // Display transaction history
    public function showTransactionHistory() {
        echo "<h3>Transaction History</h3>";
        foreach ($this->transactionHistory as $transaction) {
            echo $transaction . "<br>";
        }
    }
}
?>
