<?php
    echo "helloworld\n";

    //COMMENTS LOOK LIKE THIS

    define('PI', 3.14);
    $opening = 'hello universe';
    $count = 6; //integer
    $price = 9.50; //double or float
    $first_name = 'bob'; //string
    $first_name = "Bob"; //string
    $is_valid = true; //boolean
    $nullVariable; //NULL, no value assigned so given null

    echo(@$nullVariable);
    if(@!$nullVariable)
    {
        echo("True\n");
    } else
    {
        echo("False\n");
    }


    echo($opening . "" . $first_name); // ugly but works
    echo("$opening and $first_name"); //does work!!!!
    echo('$opening and $first_name'); //doesnt work
?>
