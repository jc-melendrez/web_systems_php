<?php
session_start();
include "db.php";
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$user_name = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM rentals");
$stmt->execute();
$result = $stmt->get_result();

$user_total_applications = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? ");
$user_total_applications->bind_param('i', $user_id);
$user_total_applications->execute();
$user_total_applications_result = $user_total_applications->get_result();

$status = 'pending';
$total_pending_stmt = $conn->prepare("SELECT * FROM applications WHERE tenant_id = ? AND status = ?");
$total_pending_stmt->bind_param('is', $user_id, $status);
$total_pending_stmt->execute();
$total_pending_result = $total_pending_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EasyRentals Dashboard</title>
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

.header h1 {
    font-size: 32px;
    margin: 0;
    color: #1f2d3d;
}

.subtitle {
    font-size: 16px;
    color: #607d8b;
    margin-top: 6px;
    margin-bottom: 25px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 22px;
    margin-bottom: 35px;
}

.feature-card {
    background: #fff;
    border-radius: 18px;
    padding: 25px 20px;
    text-align: center;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    transition: transform 0.2s;
}

.feature-card:hover {
    transform: translateY(-4px);
}

.feature-card h2 {
    font-size: 30px;
    margin: 0;
    color: #1f2d3d;
}

.feature-card p {
    font-size: 15px;
    color: #607d8b;
    margin-top: 6px;
}

.listings-title {
    font-size: 22px;
    font-weight: 700;
    color: #1f2d3d;
    margin-bottom: 18px;
}

.rentals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 22px;
}

.rental-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    transition: transform 0.2s;
}

.rental-card:hover {
    transform: translateY(-4px);
}

.rental-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.rental-info {
    padding: 18px;
}

.rental-title a {
    font-size: 19px;
    font-weight: 600;
    color: #1f2d3d;
    text-decoration: none;
}
.rental-title a:hover {
    text-decoration: underline;
}

.rental-price {
    font-size: 16px;
    color: #7f8c8d;
    margin-top: 6px;
}

@media (max-width: 900px) {
    .dashboard {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        padding: 18px;
    }
    .sidebar a {
        margin-right: 12px;
        margin-bottom: 0;
    }
    .main {
        padding: 22px;
    }
}
</style>
</head>

<body>

<div class="dashboard">

<div class="sidebar">
    <h2><a href="home.php" style="display:block; color:inherit; text-decoration:none; font-size: 23px">EasyRentals</a></h2>
    <a href="browse_rentals.php">Browse Rentals</a>
    <a href="my_applications.php">My Applications</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <div class="subtitle">Your dashboard at a glance</div>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <h2><?php echo $result->num_rows;?></h2>
            <p>Total Rentals</p>
        </div>

        <div class="feature-card">
            <h2><?php echo $user_total_applications_result->num_rows;?></h2>
            <p>Applications</p>
        </div>

        <div class="feature-card">
            <h2><?php echo $total_pending_result->num_rows;?></h2>
            <p>Pending</p>
        </div>
    </div>

    <div class="listings-title">Latest Rentals</div>

    <div class="rentals-grid">
        <?php 
        $count = 0;
        while($row = $result->fetch_assoc()){
            $count += 1;
            $price = number_format($row['price'], 0);
            echo "<div class='rental-card'>
                    <img src='http://127.0.0.1:8000/media/".$row['image']."' alt='Property Picture'>
                    <div class='rental-info'>
                        <div class='rental-title'>
                            <a href='view_rental.php?id=".$row['rental_id']."'>
                                ".$row['title']."
                            </a>
                        </div>
                        <div class='rental-price'>₱".$price." / month</div>
                    </div>
                </div>";
            if($count > 4) break;
        }
        ?>
    </div>

</div>

</div>
</body>
</html>
