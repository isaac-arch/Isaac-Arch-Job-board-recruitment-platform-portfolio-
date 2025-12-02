<?php 
include "config.php"; 

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            session_start();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['name'] = $row['name'];

            echo "<script>alert('Login Successful');</script>";

            if($row['role'] == 'company'){
                echo "<script>window.location='dashboard_company.php';</script>";
            } else {
                echo "<script>window.location='dashboard_jobseeker.php';</script>";
            }
        } else {
            echo "<script>alert('Incorrect Password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body style="font-family:Arial; padding:20px;">

<h2 style="text-align:center">Login</h2>

<form method="POST" style="width:50%; margin:auto; background:white; padding:20px; border-radius:8px">

<input type="email" name="email" placeholder="Email" required
style="width:100%; padding:10px; margin:10px 0">

<input type="password" name="password" placeholder="Password" required
style="width:100%; padding:10px; margin:10px 0">

<button name="login"
style="padding:10px; width:100%; background:#28a745; color:white; border:none; border-radius:5px">
Login
</button>

</form>

</body>
</html>