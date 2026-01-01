<?php


$server = "localhost";
$user = "root";
$password= "";

$connection = mysqli_connect($server, $user, $password);

if(!$connection){
    echo "Connection Failed" . mysqli_connect_error();
}
$createDatabase = "CREATE DATABASE IF NOT EXISTS university_student";
if(mysqli_query($connection, $createDatabase)){
    echo "Database connected successfully";
}else{
    echo "Database cannot connected successfully" . mysqli_error($connection);
}
"INSERT INTO students (id, name, email, password, roll number) VALUES (2, "Akram", "akram@gmail.com", "oj678", 121212)";


?>