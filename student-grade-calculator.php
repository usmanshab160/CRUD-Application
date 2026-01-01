<?php
$total_number = $obt_number = "";
$E_total_number = $E_obt_number = "";
$percentage = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(empty($_POST["total_number"])){
        $E_total_number = "Please enter the Total Number";
    }else{
        $total_number = $_POST["total_number"];
    }
     if(empty($_POST["obt_number"])){
        $E_obt_number = "Please enter the Total Number";
    }else{
        $obt_number = $_POST["obt_number"];
    }
}
// Percentage Formula
    if(!empty($total_number) && !empty($obt_number)){
        $percentage = ($obt_number/$total_number) * 100;
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
</head>
<body>
    <div class="container">
        <h1>Student Subjects Grades Calculator</h1>
        <form method = "POST">
            <div>Total Marks of Subject: <input type = "number" name = "total_number" placeholder="Enter the Total Number of the Subject"/></div>
        <div>Obtained Marks of Subject: <input type = "number" name = "obt_number" placeholder="Enter the Total Number of the Subject"/></div>
        <button type= "submit">Submit</button>    
    </form>
    </div>
    <h1>Output</h1>
    <div><h3>Total Marks of Subject: <?php echo $total_number; ?></h3></div>
    <div><h3>Obtained Marks of Subject: <?php echo $obt_number; ?></h3></div>
    <h1>Result</h1>
    <div><h3>Percentage: <?php echo "Total Marks is $total_number and Obtained Marks is $obt_number
    and the Percentage is $percentage %."; ?></h3></div>
    <?php 
    if($percentage >= 90){
    echo "A+ Grade";
    }elseif($percentage >= 70){
    echo "A Grade";
    }elseif($percentage >= 50){
    echo "B Grade";
    }elseif($percentage >= 33){
    echo "C Grade";
    }else{
    echo "Fail";
}

    ?>
    <!-- <div><h3>Percentage: <?php echo "Total Marks is $total_number and Obtained Marks is $obt_number
    and the Percentage is $percentage %."; ?></h3></div> -->
</body>
</html>