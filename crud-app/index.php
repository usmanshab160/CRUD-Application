<?php
require_once "config.php";

$query = "SELECT * FROM `information`";
$result = mysqli_query($conn, $query);
$row_counter = mysqli_num_rows($result);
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
    <div class="container">
        <h2 class="text-center">PHP CRUD APPLICATION</h2>
        <div class="row">
            <div class="col-9"></div>
            <div class="col-3">
                <a class="btn btn-primary" href="foam.php">Add Data</a>
            </div>
        </div>
        <!-- Table -->
         <table class="table">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">Gender</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
<?php while($data = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $data['name'] ?></td>
        <td><?= $data['email'] ?></td>
        <td><?= $data['password'] ?></td>
        <td><?= $data['gender'] ?></td>
        <td>
            <a href="update.php?id=<?= $data['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="delete.php?id=<?= $data['id'] ?>" class="btn btn-danger">Delete</a>
        </td>
    </tr>
<?php } ?>

  </tbody>
</table>
    </div> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>