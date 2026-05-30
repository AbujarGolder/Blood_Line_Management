<?php
include '../config.php';

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | LifeSaver</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-body">

<div class="login-container">

    <!-- LEFT SIDE -->
    <div class="login-left">
        <h1>🩸 LifeSaver</h1>
        <p>
            Welcome back!  
            Your contribution saves lives.  
            Login to manage your donor profile.
        </p>
        <a href="../index.php" class="back-home">← Back to Home</a>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-right">

        <div class="login-card">

            <h2>Sign In</h2>

            <?php if($error != ""): ?>
                <div class="login-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>

            <p class="register-link">
                Don't have an account?
                <a href="register.php">Register Now</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>