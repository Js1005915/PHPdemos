<?php 

date_default_timezone_set('America/Chicago');
function todaysDate(){
    $timestamp = time();
    echo($timestamp . "\n");
    $todaysDate = date('m-d-y h:i' );
     echo($todaysDate . "\n");
}

// todaysDate()

function calculateFutureDate($daysToAdd = 0){
    $timestamp = time();
    $futureTimeStamp = strtotime("+$daysToAdd days", $timestamp);
    $FutureDate = date('Y-m-d: D', $futureTimeStamp );
    echo($FutureDate . "\n");
}
calculateFutureDate(5);

?>