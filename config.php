<?php
$selvername ="localhost";
$username ="root";
$password ="";
$dbname= "t_mabeli";

$conn = mysqli_connect($selvername,$username,$password,$dbname);

if(!$conn){
    die("connectio failed: ".mysqli_connect_error());
}

?>