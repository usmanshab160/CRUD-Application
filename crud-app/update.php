<?php
require_once "config.php";
  $id = $_GET['id'];
   $get_foam_data = "SELECT `id`, `name`, `email`, `password`, `gender` FROM `information` WHERE `id` = $id;";
 $get_data_query_result = mysqli_query($conn, $get_foam_data);
  $array_data =  mysqli_fetch_assoc($get_data_query_result); 
//  echo  $result;

if($_SERVER['REQUEST_METHOD'] === "POST"){
  if(!empty($_POST['name'])){
    $Name = $_POST['name'];
  }
  if(!empty($_POST['email'])){
    $Email = $_POST['email'];
  }
  if(!empty($_POST['password'])){
    $Password = $_POST['password'];
  }
  if(!empty($_POST['gender'])){
    $Gender = $_POST['gender'];
  }

$query = "UPDATE `information` SET `name` = '$Name', `email` = '$Email', `password` = '$Password',`gender` = '$Gender' 
    WHERE `information`.`id` = $id ;";
    $result = mysqli_query($conn, $query);

if($result){
  echo "<script> location ='index.php' </script>";
}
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
    <h2>CRUD Application</h2>
    <div class="container">
        <form method="POST">
  <div class="form-group">
    <label for="exampleInputEmail1">Name</label>
    <input type="text" name="name" value=<?php echo $array_data['name']; ?> class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="form-group">
    <label for="exampleInputPassword1">Email</label>
    <input type="email" name="email" value=<?php echo $array_data['email'];?> class="form-control" id="exampleInputPassword1">
  </div>
    <div class="form-group">
    <label for="exampleInputEmail1">Password</label>
    <input type="password" name="password" value=<?php echo $array_data['password'];?> class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
   <label for="exampleInputEmail1">Select Gender</label>
<select class="form-select" aria-label="Default select example" name="gender">
  
  <option value="">Open this select menu</option>

  <option value="male" <?php if($array_data['gender'] === 'male') echo 'selected'; ?>>
    Male
  </option>

  <option value="female" <?php if($array_data['gender'] === 'female') echo 'selected'; ?>>
    Female
  </option>

  <option value="both" <?php if($array_data['gender'] === 'both') echo 'selected'; ?>>
    Both
  </option>

</select>


  <button type="submit" class="btn btn-primary mt-4">Update Data</button>
</form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>