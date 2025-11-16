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
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f7f9;
    color: #333;
}

.dashboard {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 220px;
    background: #2c3e50;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 30px 15px;
}

.sidebar h2 {
    font-size: 20px;
    margin-bottom: 25px;
    font-weight: 700;
}

.sidebar a {
    text-decoration: none;
    color: #fff;
    padding: 12px 10px;
    margin-bottom: 10px;
    border-radius: 8px;
    display: block;
    transition: background 0.2s;
}

.sidebar a:hover {
    background: #34495e;
}

.main {
    flex: 1;
    padding: 30px 25px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.header .subtitle {
    font-size: 16px;
    opacity: 0.7;
    margin-top: 5px;
    color: #5d6d7e;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.feature-card {
    background: #ffffff;
    padding: 25px 15px;
    border-radius: 12px;
    box-shadow: 0 5px 12px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.feature-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 18px rgba(0,0,0,0.12);
}

.feature-card h2 {
    font-size: 28px;
    margin: 0 0 8px 0;
    color: #2c3e50;
}

.feature-card p {
    margin: 0;
    font-size: 14px;
    color: #7f8c8d;
}

.listings-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #2c3e50;
}

.rentals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 22px;
}

.rental-card {
    background: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.07);
    display: flex;
    flex-direction: column;
    transition: transform 0.2s, box-shadow 0.2s;
}

.rental-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

.rental-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid #eee;
}

.rental-info {
    padding: 15px;
    display: flex;
    flex-direction: column;
}

.rental-title {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #34495e;
}

.rental-price {
    font-size: 15px;
    font-weight: 500;
    color: #7f8c8d;
}

@media (max-width: 900px) {
    .dashboard {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        padding: 15px;
    }
    .sidebar a {
        margin: 0 10px 0 0;
    }
    .main {
        padding: 20px;
    }
}
</style>
</head>
<body>

<div class="dashboard">

<div class="sidebar">
    <h2>EasyRentals</h2>
    <a href="browse_rentals.php">Browse Rentals</a>
    <a href="my_applications.php">My Applications</a>
    <a href="#">Profile</a>
    <a href="#">Logout</a>
</div>

<div class="main">
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h1>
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
        while($row = $result->fetch_assoc()){
            $price = number_format($row['price'], 0);
            echo "<div class='rental-card'>
                <img src='http://127.0.0.1:8000/media/".$row['image']."' alt='Property Picture'>
                <div class='rental-info'>
                    <div class='rental-title'>". $row['title'] ."</div>
                    <div class='rental-price'>₱". $price ." / month</div>
                </div>
            </div>";
        }
        ?>
    </div>
</div>

</div>
</body>
</html>
