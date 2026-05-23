<?php
include "config.php";
$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}
else{
    $search = "";
}
if($search == ""){
    $sql = "select * from student";
}
else{
$sql = "select * from student where f_name like '%$search%' or id like '%$search%'";
}
$query = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>table</title>
   <style>
        body{
            background-color: white;
            margin: 0px;
          
        }
        table{
           border: 2px;
           padding: 8px 4px;
            margin: 20px auto;
            border-collapse: collapse;
           
         
        }
        tr{
            height: 35px;
            line-height: 1;
        }
        h1{
            font-size: 45px;
            text-align: center;
         
        }
        .ta{
            table-layout: fixed;
            width: 100%;
            margin: 20px auto;
            border-radius:10px;
            border: 20px;
            border-collapse: collapse;
        }
    
        
        
        .td{
            table-layout: fixed;
            border-collapse: 0px;
            width: 100%;
            padding: 4px 8px;
            margin: 0%;
        }
        .search{
            margin-left:1100px;
             
        }
        .btn{
  
    background: blue;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    padding-top: 8px;
    padding-bottom: 8px;
    text-align: center;
    
    
    
        }
        .btn:hover{
            
         background: green;
        }
        .ed{
            outline:none;
            border-radius: 4px;
            background-color: green;
            color: white;
             padding: 5px;
        }
        .de{
            outline:none;
            border-radius: 4px;
            background-color: red;
            color: white;
             padding: 5px;
        }
      

    </style>
</head>

<body>

    <h1>STUDENT INFORMATION</h1>
        <form action="view.php" method="GET">
        <div class="search">
         <input type="text" name="search" style=" padding-top: 8px; padding-bottom: 8px;border-radius: 4px; outline:none;"placeholder="Search student..." value="<?php echo $search; ?>">
        <input type="submit" value="Search"  class="btn">
</div>
    </form>
    <table  class="ta">
        <tr>
            <th>Id</th>
            <th>Farst Name</th>
            <th>Last Name</th>
            <th>Course</th>
            <th>gender</th>
             <th>Email</th>
            <th>Phone No</th>
            <th>Action</th>
        </tr>
    </table>
</body>
</html>
<?php 

while($row = mysqli_fetch_assoc($query)){
    echo "<table border='1px' class = 'td'>";
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['f_name']."</td>";
    echo "<td>".$row['l_name']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['tel']."</td>";
    echo "<td>
    <a href ='edit_student.php?id={$row['id']}'class='ed'>Edit</a>
    <a href ='delete_student.php?id={$row['id']}'class='de'>Delete</a>
    </td>";
    echo "</tr>";
    echo "</table>";

}
?>