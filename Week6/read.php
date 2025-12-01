<?php 

    

    function compile(){

        
    $filename = "stock.csv";
    $csvPath = __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . $filename;

        if (!is_file($csvPath)) {
        die("File not found: $filename");
    }
    $file = fopen($csvPath, 'rb');


    $stocks = array();

    while (!feof($file)){
        $stock = fgetcsv($file);


        if ($stock === false) continue;

        $stocks[] = $stock;
    }
    fclose($file);

    return($stocks);
    
    }

    print_r(compile());

?>