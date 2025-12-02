<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Company Dashboard</title>
</head>

<body style="font-family:Arial; padding:20px;">

<h2>Welcome, <?php echo $_SESSION['name']; ?> (Company)</h2>

<div style="margin-top:20px;">
    <a href="post_job.php" style="padding:10px; background:#007bff; color:white; text-decoration:none;">Post New Job</a>
    <a href="view_jobs.php" style="padding:10px; background:#28a745; color:white; text-decoration:none; margin-left:10px;">View My Jobs</a>
</div>

</body>
</html>