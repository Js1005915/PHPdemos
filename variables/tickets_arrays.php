<!DOCTYPE html>

<html lang="en">

<?php
define('TICKET_PRICE', 12.50);
define('THEATER_NAME', 'OTC Cinema');
?>

    <head>

    </head>

    <body>
    <?php
    

    $customer = "Joshua";
    $tickets = "3";
    $hasCoupon = true;
    $snack = null;

    
    

    ?>
    <h1>
        <?php
        echo(THEATER_NAME);
        ?>
    </h1>

    <?php
    echo("Customer: " . $customer . "<br>");
    echo("Tickets: $tickets")

    ?>
    
    
    
    </body>
</html>