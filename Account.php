<!--

INCOGNITO, Rich Cristoff C.
WD - 201
6DWEB
January 14, 2026 

-->

<?php 

    class Account { // 1
        public string $accountNumber;
        public string $accountType;
        public float $balance;

        public function __construct($accountNumber, $accountType, $balance){
            $this->accountNumber = $accountNumber;
            $this->accountType = $accountType;
            $this->balance = $balance;
        }


        public function getAccountNumber() {
            return $this->accountNumber;
        }

        public function getAccountType(){
            return $this->accountType;
        }

        public function getBalance(){
            return $this->balance; 
        }

        public function deposit(float $amount): float{ 
            $this->balance += $amount;
            return $this->balance;
        }

        public function withdraw(float $amount): float{
            $this->balance -= $amount;
            return $this->balance;
        }




    }


?>

