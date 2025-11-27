<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: browse_rentals.php");
    exit();
}

$rental_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM rentals WHERE rental_id = ?");
$stmt->bind_param("i", $rental_id);
$stmt->execute();
$rental = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$rental) {
    header("Location: browse_rentals.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? AND rental_id = ?");
$stmt->bind_param("ii", $user_id, $rental_id);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

$applied = $application ? true : false;

$stmt = $conn->prepare("SELECT * FROM applications WHERE rental_id = ? AND status = 'approved'");
$stmt->bind_param("i", $rental_id);
$stmt->execute();
$occupied = $stmt->get_result()->fetch_assoc() ? true : false;
$stmt->close();

$stmt = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? AND status = 'approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$already_occupying = $stmt->get_result()->fetch_assoc() ? true : false;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $rental['title'] ?> - EasyRentals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #eef2f5;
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
.sidebar .active-link {
    background: #2f3f52;
    color: #fff;
}
.main {
    flex: 1;
    padding: 30px;
}
.header h1 {
    font-size: 32px;
    margin: 0;
    color: #1f2d3d;
}
.subtitle {
    font-size: 16px;
    color: #607d8b;
    margin-bottom: 20px;
}
.rental-container {
    background: #fff;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    max-width: 800px;
}
.rental-image {
    width: 380px;
    height: auto;
    object-fit: contain;
    border-radius: 12px;
    margin-bottom: 20px;
    display: block;
}
.rental-title {
    font-size: 25px;
    font-weight: 700;
    color: #1f2d3d;
    margin-bottom: 10px;
}
.rental-price {
    font-size: 20px;
    color: #7f8c8d;
    margin-bottom: 15px;
}
.section-title {
    font-size: 18px;
    font-weight: 600;
    margin-top: 20px;
    margin-bottom: 8px;
}
.apply-btn, .cancel-btn {
    display: inline-block;
    padding: 12px 18px;
    background: #1f2d3d;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-size: 16px;
    margin-top: 20px;
    cursor: pointer;
    transition: background 0.2s;
}
.apply-btn:hover, .cancel-btn:hover {
    background: #2f3f52;
}
textarea {
    width: 100%;
    min-height: 80px;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #cfd8dc;
    font-size: 14px;
    resize: vertical;
}
.notice {
    margin-top: 20px;
    padding: 12px;
    background: #e74c3c;
    color: #fff;
    border-radius: 10px;
}
</style>
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2><a href="home.php" style="display:block; color:inherit; text-decoration:none; font-size: 23px">EasyRentals</a></h2>
        <a href="browse_rentals.php" class="active-link">Browse Rentals</a>
        <a href="my_applications.php">My Applications</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Rental Details</h1>
            <div class="subtitle">View complete information</div>
        </div>

        <div class="rental-container">
            <img src="http://127.0.0.1:8000/media/<?= $rental['image'] ?>" class="rental-image">

            <div class="rental-title"><?= $rental['title'] ?></div>
            <div class="rental-price">₱<?= $rental['price'] ?> / month</div>

            <div class="section-title">Description</div>
            <div><?= nl2br($rental['description']) ?></div>

            <?php if ($occupied): ?>
                <div class="notice">This rental is already occupied. You cannot apply.</div>
            <?php elseif ($already_occupying): ?>
                <div class="notice">You are already occupying another rental. You cannot apply to this one.</div>
            <?php elseif (!$applied): ?>
                <form method="post" action="apply.php?id=<?= $rental['rental_id'] ?>" onsubmit="return confirm('Are you sure you want to apply?');">
                    <div class="section-title">Message (optional)</div>
                    <textarea name="message" placeholder="Write a message to the landlord..."></textarea>
                    <button type="submit" class="apply-btn">Apply Now</button>
                </form>
            <?php else: ?>
                <a class="cancel-btn" href="cancel_application.php?id=<?= $rental['rental_id'] ?>" onclick="return confirm('Are you sure you want to cancel your application?');">Cancel Application</a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
