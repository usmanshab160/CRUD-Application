<?php
$name = $f_name = $password = $number = $email = $gender = $hobbies = $url = $date = "";
$E_name = $E_f_name = $E_email = $E_gender = $E_hobbies = $E_url = $E_date = $E_password = $E_number = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(empty($_POST["name"])){
        $E_name = "Name is required";
    }else{
        $name = dataCleaner($_POST["name"]);
    }
    if(empty($_POST["f_name"])){
        $E_f_name = "Father Name is required";
    }else{
         $f_name = dataCleaner($_POST["f_name"]);
    }
    if(empty($_POST["password"])){
        $E_password = "Password is required";
    }else{
        $password = dataCleaner($_POST["password"]);
    }
    if(empty($_POST["number"])){
        $E_number = "Number is required";
    }else{
        $number = dataCleaner($_POST["number"]);
    }
    if(empty($_POST["email"])){
        $E_name = "Email is required";
    }else{
        $email = dataCleaner($_POST["email"]);
    }
    if(empty($_POST["gender"])){
        $E_gender = "Gender is required";
    }else{
        $gender = $_POST["gender"];
    }
    if(empty($_POST["hobbies"])){
        $E_hobbies = "Hobbies is required";
    }else{
        $hobbies = $_POST["hobbies"];
    }
    if(empty($_POST["url"])){
        $E_url = "Url is required";
    }else{
        $url = dataCleaner($_POST["url"]);
    }
    if(empty($_POST["date"])){
        $E_date = "DoB is required";
    }else{
        $date = dataCleaner($_POST["date"]);
    }
}

function dataCleaner($info){
    $info = trim($info);
    $info = stripslashes($info);
    $info = htmlspecialchars($info);
    return $info;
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
    <div><h2>Input Form for Practice</h2></div>
    <form method = "POST">
    <div>Name: <input name = "name" type = "text"/></div>
    <span>* <?php echo "$E_name"; ?></span>
</br>
    <div>F-Name: <input name = "f_name" type = "text"/>
    <span>* <?php echo "$E_f_name"; ?></span>
</div></br>
    <div>Password: <input name = "password" type = "password"/>
    <span>* <?php echo "$E_password"; ?></span>
</div></br>
    <div>Phone Number: <input name = "number" type = "number"/>
    <span>* <?php echo "$E_number"; ?></span>
</div></br>
    <div>Email: <input name = "email" type = "email"/>
    <span>* <?php echo "$E_email"; ?></span>
</div></br>
    <div><b>Select Gender: </b></div>
    <span>* <?php echo "$E_gender"; ?></span>
    <div><input type="radio" name = "gender" value = "Male">Male</div>
    <div><input type="radio" name = "gender" value = "Female">Female</div>
    <div><input type="radio" name = "gender" value = "Both">Both</div>
    <div><b>Select Your Hobbies: </b>
    <span>* <?php echo "$E_hobbies"; ?></span>
</div>
    <div><input type="checkbox" name="hobbies[]" value = "Reading">Reading</div>
    <div><input type="checkbox" name="hobbies[]" value = "Traveling">Traveling</div></div>
    <div><input type="checkbox" name="hobbies[]" value = "Gaming">Gaming</div></div>
    <div><input type="checkbox" name="hobbies[]" value = "Planting">Planting</div></div>
    <div><input type="checkbox" name="hobbies[]" value = "Hiking">Hiking</div></div>
    <div><input type="checkbox" name="hobbies[]" value = "Fitness">Fitness</div></div>
    <div>Enter your favorite website: <input type="url" name="url">
    <span>* <?php echo "$E_url"; ?></span>
</div></br>
    <div>Enter your Date of Birth: <input type="date" name="date" />
    <span>* <?php echo "$E_date"; ?></span>
</div>
    <button type="submit">Submit</button>
    </form>
    <h1>Form Output</h1>
    <div>Name: <?php echo $name ?></div>
    <div>Father Name: <?php echo $f_name ?></div>
    <div>Password: <?php echo $password ?></div>
    <div>Phone Number: <?php echo $number ?></div>
    <div>Email: <?php echo $email ?></div>
    <div>Gender: <?php echo $gender ?></div>
    <div>Hobbies: <?php  
    for ($i=0; $i < count($hobbies); $i++) { 
        echo "$hobbies[$i], ";
    }
     ?></div>
    <div>Website: <?php echo $url ?></div>
    <div>Date of Birth: <?php echo $date ?></div>
</body>
</html>