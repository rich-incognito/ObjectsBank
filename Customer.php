<!--

INCOGNITO, Rich Cristoff C.
WD - 201
6DWEB
January 14, 2026 

-->

<?php 

    class Customer{ //2

    public string $firstName;
    public string $lastName;
    public array $accounts;
    

    public function __construct($firstName, $lastName, $accounts){ // 3 & 4
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->accounts = $accounts;
    }

    public function getFullName(){ // 5 & 9
        return $this->firstName . ' ' . $this->lastName; 
    }


    public function getAccounts(){
        return $this->accounts; 

    }

    }

?>