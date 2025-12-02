<?php
session_start();
include "config.php";

if($_SESSION['role'] != 'company'){
    header("Location: login.php");
    exit;
}

$job_id = $_GET['job_id'];

$sql = "SELECT applications.*, users.name, users.email 
        FROM applications 
        JOIN users ON applications.seeker_id = users.id
        WHERE applications.job_id='$job_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head><title>Applicants</title></head>

<body style="font-family:Arial; padding:20px;">

<h2>Applicants for this Job</h2>

<?php while($row = $result->fetch_assoc()){ ?>
<div style="background:white; padding:20px; border-radius:8px; margin-bottom:15px;">

<p><b>Name:</b> <?php echo $row['name']; ?></p>
<p><b>Email:</b> <?php echo $row['email']; ?></p>
<p><b>Resume:</b> <a href="<?php echo $row['resume']; ?>" target="_blank">Download</a></p>
<p><b>Applied At:</b> <?php echo $row['applied_at']; ?></p>

</div>
<?php } ?>

</body>
</html>