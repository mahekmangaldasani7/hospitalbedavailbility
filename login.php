<?php
session_start();
include 'config.php';

$error = '';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM hospitals WHERE username='$username' LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();

        if($password == $row['password']){

            // SAVE LOGIN HISTORY
            $hospital = $row['hospital_name'];
            $conn->query("INSERT INTO login_history (hospital_name) VALUES ('$hospital')");

            $_SESSION['hospital_id'] = $row['id'];
            $_SESSION['hospital_name'] = $row['hospital_name'];

            header("Location: update_beds.php");
            exit;

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "Hospital not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hospital Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.login-container{
max-width:420px;
margin:80px auto;
padding:35px;
background:white;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.15);
}

.login-title{
text-align:center;
margin-bottom:25px;
font-weight:600;
}

.btn-primary{
width:100%;
}

.error{
color:red;
text-align:center;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="login-container">

<h2 class="login-title">🏥 Hospital Login</h2>

<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-primary">Login</button>

</form>

<p class="text-center mt-3">
<a href="signup.php">Don't have an account? Sign Up</a>
</p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>