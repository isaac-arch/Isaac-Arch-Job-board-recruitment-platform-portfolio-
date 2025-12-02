<?php
session_start();
include "config.php";

if($_SESSION['role'] != 'jobseeker'){
    header("Location: login.php");
    exit;
}

$job_id = $_GET['job_id'];

if(isset($_POST['apply'])){
    $seeker_id = $_SESSION['user_id'];

    $resume = $_FILES['resume']['name'];
    $tmp = $_FILES['resume']['tmp_name'];
    $path = "uploads/" . time() . "_" . $resume;

    move_uploaded_file($tmp, $path);

    $sql = "INSERT INTO applications (job_id, seeker_id, resume, applied_at)
            VALUES ('$job_id','$seeker_id','$path',NOW())";

    if($conn->query($sql)){
        echo "<script>alert('Application Submitted Successfully'); window.location='view_jobs.php';</script>";
    } else {
        echo "<script>alert('Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Apply for Job</title></head>

<body style="font-family:Arial; padding:20px;">

<h2>Upload Resume</h2>

<form method="POST" enctype="multipart/form-data"
style="width:50%; margin:auto; background:white; padding:20px; border-radius:8px">

<input type="file" name="resume" required
style="width:100%; padding:10px; margin:10px 0">

<button name="apply"
style="padding:10px; width:100%; background:#28a745; color:white; border:none; border-radius:5px">
Submit Application
</button>

</form>

</body>
</html>