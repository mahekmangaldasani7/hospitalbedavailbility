```php
<?php
include 'config.php';

$message = "";

if(isset($_POST['signup'])){

    $hospital_name = $_POST['hospital_name'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    /* Check if username already exists */

    $check = "SELECT * FROM hospitals WHERE username='$username'";
    $result = $conn->query($check);

    if($result->num_rows > 0){

        $message = "Username already exists! Try another username.";

    }else{

        /* Insert hospital login */

        $sql = "INSERT INTO hospitals (hospital_name, username, password)
                VALUES ('$hospital_name','$username','$password')";

        if($conn->query($sql)){

            /* Automatically create bed record */

            $sql2 = "INSERT INTO beds 
                    (hospital_name,total_beds,available_beds,general_beds,emergency_beds,icu_beds)
                    VALUES ('$hospital_name',0,0,0,0,0)";

            $conn->query($sql2);

            $message = "Signup successful! You can now login.";

        }else{

            $message = "Error creating account.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Hospital Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.signup-box{
max-width:450px;
margin:80px auto;
padding:35px;
background:white;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.15);
}

</style>

</head>

<body>

<div class="signup-box">

<h2 class="text-center mb-4">Hospital Signup</h2>

<?php if($message!=""){ ?>
<div class="alert alert-info"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Hospital Name</label>
<input type="text" name="hospital_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="signup" class="btn btn-primary w-100">
Sign Up
</button>

</form>

<p class="text-center mt-3">
<a href="login.php">Already have an account? Login</a>
</p>

</div>

</body>
</html>
```
