<?php
require_once "config.php";
$id = $_GET['id'];
$query = "DELETE FROM `information` WHERE `information`.`id` = $id";
$result = mysqli_query($conn, $query);
if($result){
    echo "<script>location = 'index.php'</script>";
}
?>