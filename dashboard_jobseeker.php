<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'jobseeker'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Job Seeker Dashboard</title>
</head>

<body style="font-family:Arial; padding:20px;">

<h2>Welcome, <?php echo $_SESSION['name']; ?> (Job Seeker)</h2>

<div style="margin-top:20px;">
    <a href="view_jobs.php" style="padding:10px; background:#007bff; color:white; text-decoration:none;">Browse Jobs</a>
</div>

</body>
</html>