<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $name = $email = $password = $gender = "";
    $Error_name = $Error_email = $Error_password = $Error_gender = "";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        if(empty($_POST["name"])){
            $Error_name = "Please enter the name";
        }else{
            $name = dataCleaner($_POST["name"]);
        }
        if(empty($_POST["email"])){
            $Error_email = "Please enter the name";
        }else{
            $email = dataCleaner($_POST["email"]);
        }
        if(empty($_POST["password"])){
            $Error_password = "Please enter the password";
        }else{
            $password = dataCleaner($_POST["password"]);
        }
        if(empty($_POST["gender"])){
            $Error_gender = "Please enter the gender";
        }else{
            $gender = dataCleaner($_POST["gender"]);
        }
    }
    function dataCleaner($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    ?>
    <form method = "POST">
    <div><b>Name:</b>
        <input type="text" name="name" placeholder = "Enter your name"/>
        <span>* <?php echo "$Error_name"; ?></span>
    </div>
    <div><b>Email:</b>
        <input type="email" name="email" placeholder = "Enter your email"/>
        <span>* <?php echo "$Error_email"; ?></span>
    </div>
    <div><b>Password:</b>
        <input type="password" name="password" placeholder = "Enter your password"/>
        <span>* <?php echo "$Error_password"; ?></span>
    </div>
    <div><b>Gender:</b></br>
    <span>* <?php echo "$Error_gender"; ?></span>
        <input type="radio" name="gender" value = "Male">Male
        <input type="radio" name="gender" value = "Female">Female
        <input type="radio" name="gender" value = "Both">Both
    </div>
    <button type = "submit">Submit</button>
    </form>
</body>
</html>