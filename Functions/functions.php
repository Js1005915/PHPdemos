<?php

// Function With no parameters

function displayWelcomeMessage(){

    echo("Welcome to my Function Demo\n");

}

// displayWelcomeMessage()


// function with a parameter
function squareNumber($num){
    $square = $num * $num;
    echo("the square of $num is $square \n");
}

// squareNumber(5);

// function with parameter and optional parameter
function multiplyNumbers($num, $multiplier = 2){
    $result = $num * $multiplier;
    echo("$num multiplied by $multiplier is $result \n");
}

// multiplyNumbers(5, 10)



// funciton with a parameter and a return value

function doubleNumber($num){
    return $num * 25;

}

$strResponse = "Double 50 is " . doubleNumber(50) . "\n";
// echo($strResponse);




?>