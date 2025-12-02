<?php
session_start();
include "config.php";

$sql = "SELECT jobs.*, users.name AS company FROM jobs 
        JOIN users ON jobs.company_id = users.id 
        ORDER BY jobs.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head><title>Job Listings</title></head>

<body style="font-family:Arial; padding:20px; background:#f5f5f5;">

<h2 style="text-align:center;">Available Jobs</h2>

<a href="logout.php" style="float:right; padding:8px; background:red; color:white; text-decoration:none;">Logout</a>

<div style="margin-top:50px;">

<?php while($row = $result->fetch_assoc()){ ?>
<div style="background:white; padding:20px; border-radius:8px; margin-bottom:15px;">
    
    <h3><?php echo $row['title']; ?></h3>
    <p><b>Company:</b> <?php echo $row['company']; ?></p>
    <p><b>Location:</b> <?php echo $row['location']; ?></p>
    <p><b>Category:</b> <?php echo $row['category']; ?></p>
    <p><?php echo $row['description']; ?></p>

    <?php if($_SESSION['role'] == 'jobseeker'){ ?>
        <a href="apply.php?job_id=<?php echo $row['id']; ?>"
        style="padding:10px; background:#28a745; color:white; text-decoration:none;">
        Apply Now</a>
    <?php } ?>

    <?php if($_SESSION['role'] == 'company' && $_SESSION['user_id'] == $row['company_id']){ ?>
        <a href="view_applicants.php?job_id=<?php echo $row['id']; ?>"
        style="padding:10px; background:#007bff; color:white; text-decoration:none; margin-left:10px;">
        View Applicants</a>
    <?php } ?>

</div>
<?php } ?>

</div>

</body>
</html>