<!-- <?php
// $user_name = $password = "";
// $E_user_name = $E_password = "";
// if($_SERVER["REQUEST_METHOD"] === "POST"){
//     if(!empty($_POST["user-name"])){
//         $user_name = $_POST["user-name"];
//     }else{
//         $E_user_name = "User name is required.";
//     }
//     if(!empty($_POST["password"])){
//         $password = $_POST["password"];
//     }else{
//         $E_password = "Password is required.";
//     }
// }
// ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Login Form</h1>
    <form method = "POST">
        <div>
        <input name="user-name" type="text" placeholder = "Enter your username"/>
        <span><?php echo $E_user_name; ?></span>
    </div>
    </br>
    <div>
        <input name="password" type="password" placeholder = "Enter your password"/>
        <span><?php echo $E_password; ?></span>
    </div>
    <div><button type = "submit">OK</button></div>
    </form>
    <h1>Output</h1>
    <?php
    // if($user_name == "admin" && $password == 12345){
    //     echo "You Login Successfully";
    // }else{
    //     echo "Something went wrong";
    // }
    ?>
</body> 
</html> -->


