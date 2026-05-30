<?php
include '../config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

/* ================= HANDLE UPDATE ================= */

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // If checkbox is checked → Available
    // If not checked → Not Available
    if(isset($_POST['availability']) && $_POST['availability'] == 'Available'){
        $newStatus = 'Available';
    } else {
        $newStatus = 'Not Available';
    }

    $update = $conn->prepare("UPDATE users SET availability=? WHERE id=?");
    $update->bind_param("si", $newStatus, $id);
    $update->execute();
}

/* ================= FETCH USER ================= */

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<link rel="stylesheet" href="../css/style.css">

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>🩸 LifeSaver</h3>
        <a href="../index.php">🏠 Home</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="profile.php">👤 Profile</a>
        <a href="search.php">🔎 Search Donor</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <h2 class="dashboard-title">
            Welcome back, <?php echo htmlspecialchars($user['full_name']); ?> 👋
        </h2>

        <div class="stats-grid">

            <div class="stat-card">
                <h4>🩸 Blood Group</h4>
                <p class="blood-badge">
                    <?php echo htmlspecialchars($user['blood_group']); ?>
                </p>
            </div>

            <div class="stat-card">
                <h4>📞 Phone</h4>
                <p><?php echo htmlspecialchars($user['phone']); ?></p>
            </div>

            <div class="stat-card">
                <h4>📍 Location</h4>
                <p><?php echo htmlspecialchars($user['location']); ?></p>
            </div>

            <div class="stat-card">
                <h4>✅ Status</h4>
                <p class="<?php echo $user['availability']=='Available' ? 'status-available' : 'status-not'; ?>">
                    <?php echo $user['availability']; ?>
                </p>
            </div>

        </div>

        <!-- TOGGLE SECTION -->
        <div class="card modern-card">

            <h3>Change Donation Availability</h3>

            <form method="POST">

                <!-- Hidden field ensures something is always sent -->
                <input type="hidden" name="availability" value="Not Available">

                <label class="switch">
                    <input type="checkbox"
                           name="availability"
                           value="Available"
                           <?php echo $user['availability']=='Available' ? 'checked' : ''; ?>
                           onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>

            </form>

            <p style="margin-top:15px;">
                Current Status:
                <strong class="<?php echo $user['availability']=='Available' ? 'status-available' : 'status-not'; ?>">
                    <?php echo $user['availability']; ?>
                </strong>
            </p>

        </div>

    </div>
</div>