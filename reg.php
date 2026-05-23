<?php
include "config.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['submit'])){
        $f_name = $_POST['f_name'];
        $l_name = $_POST['l_name'];
        $course = $_POST['course'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $phone = $_POST['tel'];
    
    $sql = "INSERT INTO student(f_name,l_name,course,gender,email,tel) values('$f_name','$l_name','$course','$gender','$email','$phone')";
     
     $query= mysqli_query($conn,$sql);

     if($query){
        header("location: reg.php");
        exit();

      

       
     }

     else{
        echo"Connection error".mysqli_error($conn);
     }

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reg form</title>

    <!-- style -->
    <style>
       body{
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

form{
    background: rebeccapurple;
    width: 500px;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h1{
    text-align: center;
    color: white;
    margin-bottom: 25px;
}

label{
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    color: white;
    font-size: 15px;
}

input[type="text"],
input[type="email"],
input[type="date"]
input[type="tel"]{
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    outline: none;
}
.gender{
    color: white;
}

Phone No input [type="number"] {
 width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    outline: none;
}



input:focus{
    border-color: green;
}


button{
    width: 100%;
    padding: 12px;
    background: green;
    color: white;
    border: none;
    border-radius: 4px;
    margin-top: 20px;
    cursor: pointer;
    font-size: 16px;
}

button:hover{
    background: darkgreen;
}

</style>
</head>

<body>
    <form class ="form" action="reg.php" method="POST">
        <H1>REGISTRATION FORM </H1>
        <div name-box>
       <label>Fast Name</label> <input type="text" name="f_name" ><br>

        <label>Last Name</label> <input type="text" name="l_name"><br>

        <label>Course </label><input type="text" name="course"><br>

       <label>Email</label>  <input type="email" name="email"><br>

        <dv class="Gender">
        <label > Gender</label> <br> <input type="radio" class="Gender" name="gender" value="Female">Female
        <input type="radio" name="genser" value="Male" >Male<br>
        </dv>

        <label>Phone No</label> <input type="tel" name="tel"><br>

        <button class="btn" type= "submit" name="submit">SUBMIT</button>
        </div>
    </form>

</body>
 
