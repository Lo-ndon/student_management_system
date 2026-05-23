<?php
include "config.php";

$id =$_GET['id'];

$sql = "DELETE FROM student where id = $id";

$sql = mysqli_query($conn,$sql);

if($sql){
    header("location: view.php");
    exit;
}
?>