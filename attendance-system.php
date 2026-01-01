<?php

$students = ["Usman", "Ali", "Faizan", "Faisal", "Affan", "Moiz", "Moaz", "Saim", "Rohan", "Atif"];

for ($i=0; $i < count($students); $i++) {
    if($students[$i] == "Ali"){
        echo $students[$i] . "- Present";
    }
    if($students[$i] != "Ali"){
        echo $students[$i] . "- Absent";
    }
    echo "</br>";
}

?>