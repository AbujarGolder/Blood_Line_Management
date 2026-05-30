<?php
include '../config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$donors = [];

if(isset($_GET['blood']) && !empty($_GET['blood'])){
    $blood = $_GET['blood'];

    $stmt = $conn->prepare("SELECT full_name, blood_group, location, phone, availability 
                            FROM users 
                            WHERE blood_group=? AND availability='Available'");
    $stmt->bind_param("s", $blood);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        $donors[] = $row;
    }
}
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

    <!-- CONTENT -->
    <div class="content">

        <h2 class="dashboard-title">🔎 Find Available Donors</h2>

        <!-- SEARCH CARD -->
        <div class="card search-card">

            <form method="GET" class="search-form">

                <select name="blood" required>
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>B+</option>
                    <option>O+</option>
                    <option>AB+</option>
                    <option>A-</option>
                    <option>B-</option>
                    <option>O-</option>
                    <option>AB-</option>
                </select>

                <button type="submit" class="search-btn">
                    Search Donor
                </button>

            </form>

        </div>

        <!-- RESULTS -->
        <div class="donor-grid">

        <?php if(count($donors) > 0): ?>

            <?php foreach($donors as $donor): ?>

                <div class="donor-card">

                    <h3><?php echo htmlspecialchars($donor['full_name']); ?></h3>

                    <span class="blood-badge">
                        <?php echo htmlspecialchars($donor['blood_group']); ?>
                    </span>

                    <p>📍 <?php echo htmlspecialchars($donor['location']); ?></p>
                    <p>📞 <?php echo htmlspecialchars($donor['phone']); ?></p>

                    <span class="status-badge available">
                        ✅ Available
                    </span>

                </div>

            <?php endforeach; ?>

        <?php elseif(isset($_GET['blood'])): ?>

            <div class="empty-state">
                ❌ No available donors found for this blood group.
            </div>

        <?php endif; ?>

        </div>

    </div>

</div>