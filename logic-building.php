<!-- <?php

// User multiple product prices enter karta hai.
// Questions:
// Prices array me store karo.
// Total bill calculate karo.
// Agar total > 5000 ho to 10% discount.
// Final payable amount show karo.

// $prices = [200, 300, 500, 4001];
// $total = 0;
// for ($i=0; $i < count($prices); $i++) { 

//   $total = $prices[$i] + $total;
// }
// if($total > 5000){
//    $discount = ($total * 20) / 100;
//    $discounted_price = $total - $discount;
//    echo "10% Discount " .$discounted_price ." -/";
// }else{
//     echo $total;
// }


// </br>
// </br>
// </br>

?> -->



<!-- <?php
// $password = "";
// $E_password = "";
// if($_SERVER['REQUEST_METHOD'] === "POST"){
//     if(!empty($_POST['password'])){
//         $password = $_POST['password'];
//     }else{
//         $E_password = "Password is required";
//     }
// }
?> -->
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = "POST">
        <input type="password" name = "password"/>
        <button type="submit">Enter</button> -->
        <?php 
        // if(strlen($password) < 8){
        //     echo "Please enter more...";
        // }
        // elseif(ctype_digit($password) || (ctype_alpha($password))){
        //     echo "Weak Password";
        // }
        // ctype_alnum($password)
        // if(preg_match('/[0-9]/', $password) && preg_match('/[a-zA-Z]/', $password)){
        //  echo "Medium Password";   
        // }
        //  elseif(preg_match('/[0-9]/', $password) && preg_match('/[a-zA-Z]/', $password)){
        //     echo "Medium Password";
        // }
        // elseif(!ctype_alnum($password)){
        //     echo "Strong Password";
        // }
        // ?>
        <!-- <h5>Password: <?php echo $password; ?></h5> -->
    <!-- </form>
</body>
</html> -->

<?php
// $C_mcq_1 = $C_mcq_2 = $C_mcq_3 = $C_mcq_4 = $C_mcq_5 = "";
// $W_mcq_1 = $W_mcq_2 = $W_mcq_3 = $W_mcq_4 = $W_mcq_5 = "";
$E_mcq_1 = $E_mcq_2 = $E_mcq_3 = $E_mcq_4 = $E_mcq_5 = "";
$user_answer = [];
$user_correct_answer = [];
$user_wrong_answer = [];
// $error_message = "";
$correct_answer = ["PHP: Hypertext Preprocessor", ".php", "Rasmus Lerdorf", "All of the mentioned", "uniqueid()"];
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(!empty($_POST["mcq_1"])){
        $user_answer[] = $_POST["mcq_1"];
    }else{
        $E_mcq_1 = "Fill the MCQ";
    }
    if(!empty($_POST["mcq_2"])){
       $user_answer[] = $_POST["mcq_2"];
    }else{
        $E_mcq_2 = "Fill the MCQ";
    }
    if(!empty($_POST["mcq_3"])){
        $user_answer[] = $_POST["mcq_3"];
    }else{
        $E_mcq_3 = "Fill the MCQ";
    }
    if(!empty($_POST["mcq_4"])){
        $user_answer[] = $_POST["mcq_4"];
    }else{
        $E_mcq_4 = "Fill the MCQ";
    }
    if(!empty($_POST["mcq_5"])){
        $user_answer[] = $_POST["mcq_5"];
    }else{
        $E_mcq_5 = "Fill the MCQ";
    }
}

for ($i=0; $i < count($correct_answer); $i++) { 
    if(isset($user_answer[$i])){
        if($user_answer[$i] == $correct_answer[$i]){
            $user_correct_answer[] = $user_answer[$i];
        }else{
            $user_wrong_answer[] = $user_answer[$i];
        }
    }
    }



// for ($i=0; $i < count($user_answer); $i++) { 
//     for($c=0; $c < count($correct_answer); $c++){
//         if($correct_answer[$c] == $user_answer[$i]){
//             $user_correct_answer[] = $correct_answer[$c];
//         }elseif($correct_answer[$c] != $user_answer[$i]){
//             $user_wrong_answer[] = $user_answer[$i];
//         }
//     }
// }

// for ($i=0; $i < count($correct_answer); $i++) { 
//     if(isset($correct_answer[$i])){
//         if()
//     }
// }
for ($i=0; $i < count($user_correct_answer); $i++) { 
    echo "User Correct Answer:  " . $user_correct_answer[$i] . "</br>";
}
for ($i=0; $i < count($user_wrong_answer); $i++) { 
    echo "Wrong Answer:  " . $user_wrong_answer[$i] . "</br>";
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
    <h2>MCQ</h2>
    <!--  MCQ - 1 -->
    <form method="POST">
        <div>1- What does PHP stand for? </div>
    <input type="radio" name="mcq_1" value = "Personal Home Page">
    <label class="form-check-label" for="flexRadioDefault1">
    Personal Home Page
    </label>
    <input type="radio" name="mcq_1" value = "form-check-label">
    <label class="form-check-label" for="flexRadioDefault1">
    Private Home Page
    </label>
    <input type="radio" name="mcq_1" value="PHP: Hypertext Preprocessor">
    <label class="form-check-label" for="flexRadioDefault1">
    PHP: Hypertext Preprocessor
    </label>
    <input type="radio" name="mcq_1" value="Programming Home Page ">
    <label class="form-check-label" for="flexRadioDefault1">
    Programming Home Page 
    </label>
    <!--  MCQ - 2-->
    <div>2- PHP files have a default file extension of what?</div>
    <input type="radio" name="mcq_2" value=".html">
    <label class="form-check-label" for="flexRadioDefault1">
    .html
    </label>
    <input type="radio" name="mcq_2" value = "xml">
    <label class="form-check-label" for="flexRadioDefault1">
    .xml
    </label>
    <input type="radio" name="mcq_2" value=".py">
    <label class="form-check-label" for="flexRadioDefault1">
    .py
    </label>
    <input type="radio" name="mcq_2" value=".php">
    <label class="form-check-label" for="flexRadioDefault1">
    .php
    </label>
    <!-- MCQ - 3 -->
     <div>3- Who is the father of PHP?</div>
    <input type="radio" name="mcq_3" value="Drek Kolkevi">
    <label class="form-check-label" for="flexRadioDefault1">
        Drek Kolkevi
    </label>
    <input type="radio" name="mcq_3" value="Rasmus Lerdorf">
    <label class="form-check-label" for="flexRadioDefault1">
    Rasmus Lerdorf
    </label>
    <input type="radio" name="mcq_3" value="Willam Makepiece">
    <label class="form-check-label" for="flexRadioDefault1">
    Willam Makepiece
    </label>
    <input type="radio" name="mcq_3" value="List Barely">
    <label class="form-check-label" for="flexRadioDefault1">
    List Barely
    </label>
    <!-- MCQ - 4 -->
     <div>4- Which of the following is the correct way to add a comment in PHP code?</div>
    <input type="radio" name="mcq_4" value="#">
    <label class="form-check-label" for="flexRadioDefault1">
        #
    </label>
    <input type="radio" name="mcq_4" value="//">
    <label class="form-check-label" for="flexRadioDefault1">
    //
    </label>
    <input type="radio" name="mcq_4" value="/* */">
    <label class="form-check-label" for="flexRadioDefault1">
    /* */
    </label>
    <input type="radio" name="mcq_4" value="All of the mentioned">
    <label class="form-check-label" for="flexRadioDefault1">
    All of the mentioned
    </label>
    </label>
    <!-- MCQ - 5 -->
     <div>4- Which of the following PHP functions can be used for generating unique ids?</div>
    <input type="radio" name="mcq_5" value="md5()">
    <label class="form-check-label" for="flexRadioDefault1">
        md5()
    </label>
    <input type="radio" name="mcq_5" value="uniqueid()">
    <label class="form-check-label" for="flexRadioDefault1">
    uniqueid()
    </label>
    <input type="radio" name="mcq_5" value="mdid()">
    <label class="form-check-label" for="flexRadioDefault1">
    mdid()
    </label>
    <input type="radio" name="mcq_5" value="id()">
    <label class="form-check-label" for="flexRadioDefault1">
    id()
    </label>
    </br>
    </br>
    <button type = "submit">Submit</button>
    </form>
</body>
</html>




</br>
</br>
</br>



<?php

// $data = [1, 2, 3, 4, 5];
// $swap = "";

// for ($i= 0; $i<=count($data); $i++){
// if($data[0] == 1){
// echo 5;
// }elseif($i == 5){
// echo $i;
// }
// echo $i;
// }

echo "</br>";
echo "</br>";
echo "</br>";
echo "</br>";
$data = [
    "usman" => [
        "English" => 80,
        "Urdu" => 90,
        "Math" => 85,
        "Physics" => 90,
        "Computer" => 98
    ],
    "affan" => [
        "English" => 90,
        "Urdu" => 70,
        "Math" => 65,
        "Physics" => 90,
        "Computer" => 80
    ],
    "faisal" => [
        "English" => 80,
        "Urdu" => 90,
        "Math" => 95,
        "Physics" => 50,
        "Computer" => 90
    ],
    "faizan" => [
        "English" => 60,
        "Urdu" => 70,
        "Math" => 65,
        "Physics" => 70,
        "Computer" => 80
    ],
    "Ali" => [
        "English" => 80,
        "Urdu" => 97,
        "Math" => 74,
        "Physics" => 59,
        "Computer" => 99
    ]
];

foreach ($data as $name => $value) {
    foreach ($value as $sub => $marks) {
        echo $sub ." ". $marks."---" .$name ."</br>";  
    }
//    echo $key . "</br>";
}



echo "</br>";
echo "</br>";
echo "</br>";

$stu_data = [
    "Usman" => [
        "English" => [100 => 90],
        "Urdu" => [100 => 80],
        "Math" => [100 => 60],
        "Physics" => [100 => 90],
        "Computer" => [100 => 70],
    ],
    "Affan" => [
        "English" => [100 => 80],
        "Urdu" => [100 => 90],
        "Math" => [100 => 60],
        "Physics" => [100 => 70],
        "Computer" => [100 => 40],
    ],
    "Faisal" => [
        "English" => [100 => 80],
        "Urdu" => [100 => 80],
        "Math" => [100 => 60],
        "Physics" => [100 => 90],
        "Computer" => [100 => 90],
    ],
    "Faizan" => [
        "English" => [100 => 80],
        "Urdu" => [100 => 50],
        "Math" => [100 => 60],
        "Physics" => [100 => 40],
        "Computer" => [100 => 90],
    ],
    "Ali" => [
        "English" => [100 => 40],
        "Urdu" => [100 => 60],
        "Math" => [100 => 50],
        "Physics" => [100 => 80],
        "Computer" => [100 => 70],
    ],
    "Abdullah" => [
        "English" => [100 => 90],
        "Urdu" => [100 => 80],
        "Math" => [100 => 100],
        "Physics" => [100 => 98],
        "Computer" => [100 => 98],
    ],
    "Haziq" => [
        "English" => [100 => 32],
        "Urdu" => [100 => 30],
        "Math" => [100 => 33],
        "Physics" => [100 => 30],
        "Computer" => [100 => 35],
    ]
];
$result = [];
//$toper = "";
$max_percentage = 0;
foreach ($stu_data as $data => $value) {
    $total_marks = 0;
    $obtained_marks = 0;
    $percentage = 0;
    $grades = "";
    foreach ($value as $sub => $num) {
       foreach ($num as $total => $obt) {
        $total_marks += $total;
        $obtained_marks += $obt;
        if($total_marks > 0){
            $percentage = ($obtained_marks / $total_marks) * 100;
        }
       }
    }
    //  Identifying the grades
        if($percentage < 33){
            $grades .= "Fail";
        }elseif($percentage > 33 && $percentage < 70){
            $grades .= "B Grade";
        }elseif($percentage > 70 && $percentage < 80){
            $grades .= "A Grade";
        }elseif($percentage > 80 && $percentage < 100){
            $grades .= "A++ Grade";
        }

    $result[$name] = [
    "total_marks"    => $total_marks,
    "obtained_marks" => $obtained_marks,
    "percentage"     => $percentage,
    "grades"         => $grades,
     ];
    //  Identifying the toper
    if($percentage > $max_percentage){
        $max_percentage = $percentage;
        $toper = $name;
    }
}
echo $total_marks . "Total Marks";
echo "</br>" . $obtained_marks . "obtained_marks";
echo "</br>" . $percentage . "percentage";
echo "</br>";
echo "Toper student percentage is:" . $max_percentage . " and the name is " . $toper;
echo "</br>";
echo "</br>";

foreach ($result as $key => $value) {
    echo $key . "</br>";
    // echo "</br>";
    foreach ($value as $data => $detail) {
        echo $data . " " . $detail;
        echo "</br>";
    }
}
?>


