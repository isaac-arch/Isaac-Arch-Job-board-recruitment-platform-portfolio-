<?php include "config.php"; ?>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name','$email','$password','$role')";
    if($conn->query($sql)){
        echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body style="font-family:Arial; padding:20px">

<h2 style="text-align:center">Create Account</h2>

<form method="POST" style="width:50%; margin:auto; background:white; padding:20px; border-radius:8px">

<input type="text" name="name" placeholder="Full Name" required 
style="width:100%; padding:10px; margin:10px 0">

<input type="email" name="email" placeholder="Email" required 
style="width:100%; padding:10px; margin:10px 0">

<select name="role" style="width:100%; padding:10px; margin:10px 0">
    <option value="jobseeker">Job Seeker</option>
    <option value="company">Company</option>
</select>

<input type="password" name="password" placeholder="Password" required 
style="width:100%; padding:10px; margin:10px 0">

<button name="submit" 
style="padding:10px; width:100%; background:#007bff; color:white; border:none; border-radius:5px">
Register
</button>

</form>

</body>
</html>