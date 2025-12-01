<?php
    $cars = array("Ferrari", "Camaro", "BMW", "Mercedes"); //book array way

    $games = ['animal crossing', "harry potter"]; // can also do square brackets

    // echo($cars); bad array to string conversion error

    // print_r($cars); good takes mixed values

    // for ($i = 0; $i < count($cars); $i++)
    // {
    //     echo($cars[$i] . "\n");
    // }
        

    // foreach($cars as $car)
    // {
    //     echo($car);
    // }


    $student1 = [
        'name' => "Mitzy",
        'id' => 123456,
        'grade' => 'A'
    ];

    // print_r($student1);
    // echo($student1['name']);


    $student2 = [
        'name' => "Joe",
        'id' => 654321,
        'grade' => 'F'
    ];

    // print_r($student2);
    // echo($student2['id']);



    $roster239 = [$student1,
    $student2,

];

    // print_r($roster239);
    // echo($roster239[1]['name']);



    foreach($roster239 as $student){
        // print_r($student);
        echo("\n Student: " . $student['name'] . " Grade: " . $student['grade']);
    }
?>