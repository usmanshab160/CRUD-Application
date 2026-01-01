<?php

                            // Mini Data Cleaner App

// Remove negative numbers
// Remove numbers greater than 100
// Remove duplicate values
// Sort the array (ascending)
// Re-index the array
// Print final cleaned array
$data = [10, -5, 200, 50, 50, 90, 150, -12, 80, -70, 66, +56];
$clean_data = [];
for ($i=0; $i < count($data); $i++) { 
    if($data[$i] > 0 && $data[$i] <= 100){
        if(!in_array($data[$i], $clean_data)){
        $clean_data[] = $data[$i];
    }
    }
}
sort($clean_data);
$final_result = array_values($clean_data);
for ($i=0; $i < count($final_result); $i++) { 
    echo "Index is: $i and the Value is: $final_result[$i] </br>";
}

// print_r($clean_data);

?>