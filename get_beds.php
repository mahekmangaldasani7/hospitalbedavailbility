<?php
include 'config.php';

$sql = "SELECT * FROM beds";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Hospital Bed Availability</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.card{
border:none;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.bed-icon{
font-size:25px;
margin-right:10px;
}

.general{
color:#0d6efd;
}

.emergency{
color:#dc3545;
}

.icu{
color:#6f42c1;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-5">Hospital Bed Availability</h2>

<div class="row">

<?php
while($row = $result->fetch_assoc()){
?>

<div class="col-md-6 mb-4">

<div class="card p-4">

<h4><?php echo $row['hospital_name']; ?></h4>

<hr>

<p>
<i class="fa-solid fa-bed bed-icon general"></i>
<strong>General Beds:</strong> <?php echo $row['general_beds']; ?>
</p>

<p>
<i class="fa-solid fa-truck-medical bed-icon emergency"></i>
<strong>Emergency Beds:</strong> <?php echo $row['emergency_beds']; ?>
</p>

<p>
<i class="fa-solid fa-heart-pulse bed-icon icu"></i>
<strong>ICU Beds:</strong> <?php echo $row['icu_beds']; ?>
</p>

</div>

</div>

<?php
}
?>

</div>

<div class="text-center mt-4">

<a href="index.php" class="btn btn-primary">Back to Home</a>

</div>

</div>

<!-- Node.js Socket connection -->
<script src="http://localhost:3000/socket.io/socket.io.js"></script>

<script>
const socket = io("http://localhost:3000");

socket.on("updateBeds", function(data){
    location.reload(); 
});
</script>

</body>
</html>