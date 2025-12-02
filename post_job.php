<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company'){
    header("Location: login.php");
    exit;
}

if(isset($_POST['postJob'])){
    $company_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $category = $_POST['category'];

    $sql = "INSERT INTO jobs (company_id, title, description, location, category, created_at)
            VALUES ('$company_id','$title','$description','$location','$category',NOW())";

    if($conn->query($sql)){
        echo "<script>alert('Job Posted Successfully'); window.location='view_jobs.php';</script>";
    } else {
        echo "<script>alert('Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Post Job</title></head>

<body style="font-family:Arial; padding:20px;">

<h2>Post New Job</h2>

<form method="POST" style="padding:20px; background:white; width:60%; border-radius:10px; margin:auto;">

<input type="text" name="title" placeholder="Job Title" required
style="width:100%; padding:10px; margin:10px 0">

<textarea name="description" placeholder="Job Description" required
style="width:100%; padding:10px; margin:10px 0; height:120px;"></textarea>

<input type="text" name="location" placeholder="Location" required
style="width:100%; padding:10px; margin:10px 0">

<input type="text" name="category" placeholder="Category (e.g IT, Accounting)" required
style="width:100%; padding:10px; margin:10px 0">

<button name="postJob"
style="width:100%; padding:10px; background:#007bff; color:white; border:none; border-radius:5px">
Post Job
</button>

</form>

</body>
</html>