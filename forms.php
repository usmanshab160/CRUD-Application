<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Handling</title>
</head>
<body>
   <?php
//    for ($i=1; $i <= 10 ; $i++) { 
//     echo "5 x $i = 5*$i";
//    }


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $_POST['table'];
    for ($i= 1; $i <= $_POST['end-point']; $i++) { 
        echo $table." x ".$i." = ". $table*$i;
        echo "<br>";
    }
    // echo $_POST['table'] . "</br>";
    // echo $_POST['end-point'] . "</br>";
}


?>

    <div class="container">
        <form action="/php-practice/forms.php" method="POST">
            <div><input type="number" name="table" 
            placeholder="Enter the table number"></div>
               </br>
            <div><input type="number" name="end-point" 
            placeholder="Enter the end point of the table"></div>
               </br>
       <input type="submit" value="Submit">  
    </form>
    </div>
</body>
</html>