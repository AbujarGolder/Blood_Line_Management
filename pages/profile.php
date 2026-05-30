<?php
include '../config.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }

$id=$_SESSION['user_id'];
$user=$conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<header class="navbar">
    <div class="logo">🩸 LifeSaver</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="search.php">Search Donor</a>
        <a href="request.php">Request Blood</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="content" style="max-width:800px;margin:40px auto;">

<div class="card" style="text-align:center;padding:40px;">

<h2 style="margin-bottom:20px;">👤 My Profile</h2>

<div style="display:flex;flex-direction:column;gap:15px;align-items:center;">

<p><strong>Name:</strong> <?php echo $user['full_name']; ?></p>
<p><strong>Email:</strong> <?php echo $user['email']; ?></p>
<p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
<p><strong>Blood Group:</strong> <span style="background:#b30000;color:white;padding:5px 10px;border-radius:5px;"><?php echo $user['blood_group']; ?></span></p>
<p><strong>Location:</strong> <?php echo $user['location']; ?></p>
<p><strong>Availability:</strong> <span style="color:<?php echo $user['availability']=='Available'?'green':'red'; ?>"><?php echo $user['availability']; ?></span></p>

</div>

<a href="dashboard.php" class="btn" style="display:inline-block;margin-top:25px;">Back to Dashboard</a>

</div>

</div>

</body>
</html>