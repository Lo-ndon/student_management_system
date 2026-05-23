 
<?php 
SESSION_start();
include 'config.php';
$err = "";
if($_SERVER['REQUEST_METHOD']== "POST"){
if(isset($_POST['submit'])){
    $name = $_POST["username"];
    $pass = $_POST["password"];
    }


$sql = "select * from users where username= '$name' and passwords ='$pass'";
$result = mysqli_query($conn,$sql);
   if(mysqli_num_rows($result) == 1){
    $user = mysqli_fetch_assoc($result);
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if($_SESSION['role'] == 'admin'){
        echo $_SESSION['role'];
        header("location: admin_deshboard.html");
        exit;
    }
    else if($_SESSION['role'] == 'student'){
        header("location: student_deshboard.php");
        exit;
    }
    else{
    
        header("location: login.php");
        exit;
    }
}
}

?> 

<!DOCTYPE html>
<html>
    <head>
        <style>
            .table{
                text-align: center;
               
                
                
            }
            .home{
                margin: 40px auto;
                border: 1px solid rebeccapurple;
                border-radius: 2px;
                width: 200px;
                border-radius: 20px;
                padding:50px;
                
                
                
            }
           
            
        </style>
        <title>homepage</title>
    </head>
    <body>
        <header style="background-color: rebeccapurple; padding-bottom: 40px;">
            <h1 style="text-align: center; color:white;">NATION INSTITUTE OF BATTING [NIB]</h1>
            <h2 style="text-align: center; color:white;">STUDENT INFORMATION MANAGEMENT SYSTEM.</h4>
        </header>
        <form class="home" action="login.php" method="post">
            <div class="table">
             <h3 style= "color:rebeccapurple">LOGIN</h3>
             <label for="username" style="color: rebeccapurple">Username</label>
             <input type="text"  name ="username"placeholder="Username" style="border: 2px solid rebeccapurple; border-radius: 20px"><br><br>
             <label for="password" style="color: rebeccapurple;">Password</label>
             <input type="password"  name="password" placeholder="Password" style="border: 2px solid rebeccapurple; border-radius: 20px">
             <button type="submit" style="display: none" name="submit"></button>
             </div>

        </form>
    </body>
</html>