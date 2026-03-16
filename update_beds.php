```php
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['hospital_name'])){
header("Location: login.php");
exit();
}

$hospital_name = $_SESSION['hospital_name'];

/* Get bed data */

$sql = "SELECT * FROM beds WHERE hospital_name='$hospital_name'";
$result = $conn->query($sql);
$beds = $result->fetch_assoc();

/* Update beds */

if(isset($_POST['update'])){

$general = $_POST['general_beds'];
$emergency = $_POST['emergency_beds'];
$icu = $_POST['icu_beds'];

$total = $general + $emergency + $icu;

$update = "UPDATE beds SET 
general_beds='$general',
emergency_beds='$emergency',
icu_beds='$icu',
total_beds='$total'
WHERE hospital_name='$hospital_name'";

$conn->query($update);

header("Location: update_beds.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Update Beds</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.container-box{
max-width:750px;
margin:60px auto;
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.status-box{
background:#f8f9fa;
padding:20px;
border-radius:10px;
margin-bottom:25px;
}

</style>

</head>

<body>

<div class="container-box">

<h2 class="text-center mb-4">
🏥 Welcome, <?php echo $hospital_name; ?>
</h2>

<div class="status-box">

<h4 class="mb-3">Current Bed Status</h4>

<p><b>Total Beds:</b> <?php echo $beds['total_beds']; ?></p>

<p>🛏 General Beds: <b><?php echo $beds['general_beds']; ?></b></p>

<p>🚑 Emergency Beds: <b><?php echo $beds['emergency_beds']; ?></b></p>

<p>❤️ ICU Beds: <b><?php echo $beds['icu_beds']; ?></b></p>

</div>

<h4 class="text-center mb-3">Update Bed Availability</h4>

<form method="POST">

<div class="mb-3">
<label>🛏 General Beds</label>
<input type="number" name="general_beds" class="form-control"
value="<?php echo $beds['general_beds']; ?>" required>
</div>

<div class="mb-3">
<label>🚑 Emergency Beds</label>
<input type="number" name="emergency_beds" class="form-control"
value="<?php echo $beds['emergency_beds']; ?>" required>
</div>

<div class="mb-3">
<label>❤️ ICU Beds</label>
<input type="number" name="icu_beds" class="form-control"
value="<?php echo $beds['icu_beds']; ?>" required>
</div>

<button type="submit" name="update" class="btn btn-primary w-100">
Update Beds
</button>

</form>

<div class="text-center mt-4">

<a href="get_beds.php" class="btn btn-secondary">View All Beds</a>

<a href="logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</body>
</html>
```
