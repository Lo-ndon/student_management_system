<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $f_name = mysqli_real_escape_string($conn, $_POST['f_name']);
    $l_name = mysqli_real_escape_string($conn, $_POST['l_name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);

    $updateSql = "UPDATE student SET f_name='$f_name', l_name='$l_name', course='$course', email='$email', gender='$gender', tel='$tel' WHERE id = $id";
    if (mysqli_query($conn, $updateSql)) {
        header('Location: view.php');
        exit;
    } else {
        echo 'Update error: ' . mysqli_error($conn);
        exit;
    }
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM student WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 1) {
    $student = mysqli_fetch_assoc($result);
} else {
    echo "NO data found";
    exit;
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
input[type="date"],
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
    <form class ="form" action="" method="POST">
        <H1>REGISTRATION FORM </H1>
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
        <div class="name-box">
            <label>Fast Name</label>
            <input type="text" name="f_name" value="<?php echo htmlspecialchars($student['f_name']); ?>" required><br>

            <label>Last Name</label>
            <input type="text" name="l_name" value="<?php echo htmlspecialchars($student['l_name']); ?>"><br>

            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>"><br>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>"><br>

            <div class="Gender">
                <label>Gender</label><br>
                <input type="radio" class="Gender" name="gender" value="Female" <?php if ($student['gender'] === 'Female') echo 'checked'; ?>> Female
                <input type="radio" class="Gender" name="gender" value="Male" <?php if ($student['gender'] === 'Male') echo 'checked'; ?>> Male<br>
            </div>

            <label>Phone No</label>
            <input type="tel" name="tel" value="<?php echo htmlspecialchars($student['tel']); ?>"><br>

            <button class="btn" type="submit" name="submit">SUBMIT</button>
        </div>
    </form>

</body>
 
