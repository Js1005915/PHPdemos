<?php 

function showNow(){
    $currentTime = time();
    echo($currentTime . "\n");
    echo(date('d-m-y h-i', $currentTime) . "\n");
}

// showNow();

function showStringData($str){
    $newtime = strtotime($str);
    echo($newtime  . "\n");
    echo(date('Y-d-m', $newtime) . "\n");
}
// showStringData("2025-12-25");

function showFourthOfJuly(){
    $timetilljuly = mktime(hour:9, month:7, day:4, year:2026, minute:0);
    echo($timetilljuly  . "\n");
    echo(date('m-d-y h:i' , $timetilljuly)  . "\n");
}

// showFourthOfJuly();


function addThirtyDaysBySeconds(){
    $tdtime = (time() + (30 * 24 * 60 * 60));
    echo(date('m-d-y h:i', $tdtime)  . "\n");
}

// addThirtyDaysBySeconds();


function addOneYearRelative(){
    $tddate = time();
    $oneyear = strtotime("+1 year");
    echo($oneyear  . "\n");
    echo(date('m-d-Y', $oneyear )  . "\n");
}

// addOneYearRelative()

function showCentralTime(){
    echo(date('m-d-Y h:i') . "\n" );
    date_default_timezone_set("America/Chicago");
    echo(date('m-d-Y h:i ') . "\n");
}

showCentralTime()

?>