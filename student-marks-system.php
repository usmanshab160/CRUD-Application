<?php
// User total marks aur obtained marks enter kare.
// Percentage calculate karo.
// Grade decide karo:
// 80+ → A
// 70–79 → B
// 60–69 → C
// <60 → Fail
// Agar obtained marks total se zyada ho, error show karo.
// 👉 Concepts: variables, if/else, basic math
$total_marks = $obt_marks = "";
$E_total_marks = $E_obt_marks = $E_percentage = "";
$percentage = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
       if(!empty($_POST["total_marks"])){
        $total_marks = $_POST["total_marks"];
       }else{
        $E_total_marks = "Total Number is required!";
       }if(!empty($_POST["obt_marks"])){
        $obt_marks = $_POST["obt_marks"];
       }else{
        $E_obt_marks = "Obtained Marks is Required";
       }
}
    if(!empty($total_marks) && !empty($obt_marks)){
    $percentage = round(($obt_marks/$total_marks)*100);
    }
    if ($obt_marks > $total_marks) {
        $E_percentage = "Something went wrong";
        $percentage = $E_percentage;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = "POST">
        <h2>Enter the Total and Obtained Marks</h2>
        <div>
            <span>Enter the Total Marks:</span>
            <input type = "number" name="total_marks"/>
            <span></span>
        </div>
           </br>
        <div>
            <span>Enter the Obtained Marks:</span>
            <input type = "number" name="obt_marks"/>
        </div>
            </br>
        <button type="submit">View Results</button>
    </form>
    <h2>Output</h2>
    <h2>Total Marks: <?php echo $total_marks; ?></h2>
    <h2>Obtained Marks: <?php echo $obt_marks; ?></h2>
    <h2>Percentage of the Marks: <?php echo $percentage . "%"; ?></h2>
    <h2>Grades: </h2>
    <?php
    if ($obt_marks > $total_marks) {
        $E_percentage = "Something went wrong";
        $percentage = $E_percentage;
    }else{
         if($percentage < 60){
        echo "Fail";
    }elseif($percentage >= 60 && $percentage <= 69){
        echo "C Grade";
    }elseif($percentage >= 70 && $percentage <= 79){
        echo "B Grade";
    }elseif($percentage >= 80){
        echo "A Grade";
    }
    }
    ?>
</body>
</html>