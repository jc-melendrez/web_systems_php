<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM tenants WHERE tenant_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM applications WHERE tenant_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_applications = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT rentals.title, rentals.price FROM applications 
    JOIN rentals ON applications.rental_id = rentals.rental_id
    WHERE applications.tenant_id = ? AND applications.status = 'approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$occupying = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile - EasyRentals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    margin: 0;
    background: #eef2f5;
    font-family: 'Segoe UI', sans-serif;
    color: #333;
}
.dashboard {
    display: flex;
    min-height: 100vh;
}
.sidebar {
    width: 230px;
    background: #1f2d3d;
    color: #fff;
    padding: 30px 18px;
    display: flex;
    flex-direction: column;
}
.sidebar h2 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
}
.sidebar a {
    color: #cfd8dc;
    text-decoration: none;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 12px;
    transition: 0.2s;
    font-size: 15px;
}
.sidebar a:hover {
    background: #2f3f52;
    color: #fff;
}
.main {
    flex: 1;
    padding: 30px;
}
.header {
    margin-bottom: 20px;
}
.header h1 {
    font-size: 32px;
    margin: 0;
    color: #1f2d3d;
}

.profile-card {
    background: #fff;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    max-width: 700px;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.profile-pic {
    width: 85px;
    height: 85px;
    background: #dfe6ed;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #607d8b;
    font-weight: bold;
}

.profile-info {
    font-size: 17px;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    margin-top: 25px;
    margin-bottom: 8px;
    color: #1f2d3d;
}

.info-row {
    margin-bottom: 8px;
    font-size: 15px;
}

.badge {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 8px;
    background: #1f2d3d;
    color: #fff;
    margin-top: 8px;
    font-size: 14px;
}

.status-occupied {
    background: #27ae60;
}
.status-none {
    background: #e74c3c;
}
</style>
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h2><a href="home.php" style="display:block; color:inherit; text-decoration:none; font-size: 23px">EasyRentals</a></h2>
        <a href="browse_rentals.php">Browse Rentals</a>
        <a href="my_applications.php">My Applications</a>
        <a href="profile.php" style="background:#2f3f52; color:#fff;">Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>My Profile</h1>
        </div>

        <div class="profile-card">

            <div class="profile-header">
                <div class="profile-pic">
                    <?= strtoupper($user['name'][0]) ?>
                </div>
                <div class="profile-info">
                    <div style="font-size:22px; font-weight:600;"><?= $user['name'] ?></div>
                    <div style="color:#607d8b;"><?= $user['email'] ?></div>
                </div>
            </div>

            <div class="section-title">Account Details</div>
            

            <div class="section-title">Applications</div>
            <div class="badge">Total Applications: <?= $total_applications ?></div>

            <div class="section-title">Rental Status</div>

            <?php if ($occupying): ?>
                <div class="info-row"><strong>Currently Renting:</strong> <?= $occupying['title'] ?></div>
                <div class="info-row"><strong>Price:</strong> ₱<?= $occupying['price'] ?> / month</div>
                <div class="badge status-occupied">Currently Occupying</div>
            <?php else: ?>
                <div class="badge status-none">Not Renting Any Property</div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
