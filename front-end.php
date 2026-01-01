<?php
$name = $f_name = $contact_number = $email = $password = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(!empty($_POST["name"])){
     $name = $_POST["name"];
    }
    if(!empty($_POST["f_name"])){
     $f_name = $_POST["f_name"];
    }
    if(!empty($_POST["contact_number"])){
     $contact_number = $_POST["contact_number"];
    }
    if(!empty($_POST["email"])){
     $email = $_POST["email"];
    }
    if(!empty($_POST["password"])){
     $password = $_POST["password"];
    }
}


$servername = "localhost";
$username = "root";
$password = "";
$database = "form";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}else{
    echo "Connected successfully";
}

// Create database
// $db = "CREATE DATABASE form";
// if (mysqli_query($conn, $db)) {
//   echo "Database created successfully";
// } else {
//   echo "Error creating database: " . mysqli_error($conn);
// }

$table_create_query = "CREATE TABLE IF NOT EXISTS `data` (`Name` VARCHAR(20) NOT NULL , `FatherName` VARCHAR(20) NOT NULL , `Number` INT(11) NOT NULL , `Email` VARCHAR(30) NOT NULL , `Password` VARCHAR(8) NOT NULL , PRIMARY KEY (`id`))";
if (mysqli_query($conn, $table_create_query)){
      echo "Table is create successfully </br>";
}else{
    echo "Error in creating table: " . mysqli_error($conn);
}

$insert_data = "INSERT INTO `data` (`Name`, `FatherName`, `Number`, `Email`, `Password`) VALUES ('$name', '$f_name', '$contact_number', '$email', '$password');";

if(mysqli_query($conn, $insert_data )){
    echo "Data is enter in the table Successfully";
}else{
    echo "Error comes on creating data on tables " . mysqli_error($conn);
}

$get_data = "Select * From data";
$result = mysqli_query($conn, $get_data);

$rows = mysqli_num_rows($result);
if($rows > 0){
    for ($i=0; $i < $rows; $i++) { 
            $row = mysqli_fetch_assoc($result);
        // echo "ID: " . $i['id'] . "Name: " . $i['Name']. "FatherName" . $i['FatherName'] . "Numbers: " . $i['Number']. "Email: " . $i['email'] . "</br>";
    echo "ID: " . $row['id'] .
         " Name: " . $row['Name'] .
         " FatherName: " . $row['FatherName'] .
         " Number: " . $row['Number'] .
         " Email: " . $row['Email'] . "<br>";
    }
}else{
    echo "0 results";
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <!-- Navbar -->
     <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<!-- Form -->
 <div class="container">
    <form method = "POST">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Father Name</label>
    <input type="text" name = "f_name"class="form-control" id="exampleInputPassword1">
  </div>
    <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Contact Number</label>
    <input type="Number" name="contact_number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
 </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>