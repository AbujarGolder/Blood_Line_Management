<?php
include '../config.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$blood=$_POST['blood'];
$location=$_POST['location'];

$stmt=$conn->prepare("INSERT INTO users(full_name,email,phone,password,blood_group,location) VALUES(?,?,?,?,?,?)");
$stmt->bind_param("ssssss",$name,$email,$phone,$password,$blood,$location);
$stmt->execute();
header("Location: login.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<div class="form-container">
<h2>Register as Donor</h2>
<form method="POST">
<input name="name" placeholder="Full Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="phone" type="tel" placeholder="Phone Number" required>
<input name="password" type="password" placeholder="Password" required>
<select name="blood">
<option>A+</option><option>B+</option><option>O+</option><option>AB+</option>
<option>A-</option><option>B-</option><option>O-</option><option>AB-</option>
</select>
<input name="location" placeholder="City/District" required>
<button>Register</button>
</form>
</div>