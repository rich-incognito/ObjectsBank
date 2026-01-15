<!--

INCOGNITO, Rich Cristoff C.
WD - 201
6DWEB
January 14, 2026 

-->

<?php
include 'classes/Account.php'; //6
include 'classes/Customer.php'; //6

    $accounts = [ //2
        new Account("20986672", "Savings", 5000),
        new Account("20986673", "Checking", -350),
        new Account("20986674", "Time Deposit", 25000), //Modify (a)
        new Account("20986675", "Bills", 1300)  //Modify (a)
    ]; //7

    $customer = new Customer("Rich", "Incognito", $accounts); // 8

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fourstik Finances</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>

 <?php include 'includes/header.php'; ?> <!-- Header  -->
 
<section>
    <h2>Name: <?= $customer->getFullName(); ?></h2> <!-- 9 -->

    <div class="container">
    <table>
        <tr>
            <th>ACCOUNT NUMBER</th>
            <th>ACCOUNT TYPE</th>
            <th>BALANCE</th>
        </tr>

        <?php foreach ($customer->getAccounts() as $account): ?> <!-- 10 -->
            <tr>
                <td><?= $account->getAccountNumber(); ?></td> <!-- 11 -->
                <td><?= $account->getAccountType(); ?></td> <!-- 11 -->

                <?php if ($account->getBalance() >= 0): ?> <!-- 12 -->
                     <td class="credit">₱<!-- Modify (b) --><?= number_format($account->getBalance(), 2); ?></td> <!-- 13 and 15 --> 
                <?php else: ?>
                    <td class="overdrawn">₱<!-- Modify (b) --><?= number_format($account->getBalance(), 2); ?></td> <!-- 14 and 15 -->
                <?php endif; ?> 
            </tr>
        <?php endforeach; ?> 
    </table>
    </div> 
    
</section> 

 <?php include 'includes/footer.php'; ?> <!-- Footer  -->

   </body>
</html>