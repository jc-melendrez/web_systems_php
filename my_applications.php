<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_name = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

$stmt = $conn->prepare("
    SELECT a.application_id, a.rental_id, a.message, a.date, a.status, r.title, r.price, r.image
    FROM applications a
    JOIN rentals r ON a.rental_id = r.rental_id
    WHERE a.tenant_id = ?
    ORDER BY a.date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$applications = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Applications - EasyRentals</title>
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
    margin-bottom: 20px;
}

.alert {
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    background: #27ae60;
    color: #fff;
    font-size: 15px;
}
.alert.error {
    background: #e74c3c;
}

.applications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 22px;
}

.application-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    transition: transform 0.2s;
}
.application-card:hover {
    transform: translateY(-4px);
}
.application-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.application-info {
    padding: 18px;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.application-title {
    font-size: 19px;
    font-weight: 600;
    color: #1f2d3d;
    text-decoration: none;
    margin-bottom: 6px;
}
.application-title:hover {
    text-decoration: underline;
}

.application-price {
    font-size: 16px;
    color: #7f8c8d;
    margin-bottom: 10px;
}

.application-message {
    background: #f0f4f8;
    padding: 10px;
    border-radius: 10px;
    font-size: 14px;
    color: #34495e;
    margin-bottom: 12px;
}

.application-date {
    font-size: 13px;
    color: #95a5a6;
    margin-bottom: 10px;
}

.application-status {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 14px;
}
.status-pending { color: #f39c12; }
.status-approved { color: #27ae60; }
.status-rejected { color: #e74c3c; }

.cancel-btn {
    display: inline-block;
    padding: 10px 14px;
    background: #e74c3c;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    margin-top: auto;
    transition: 0.2s;
}
.cancel-btn:hover {
    background: #c0392b;
}
</style>
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h2><a href="home.php" style="display:block; color:inherit; text-decoration:none; font-size: 23px">EasyRentals</a></h2>
        <a href="browse_rentals.php">Browse Rentals</a>
        <a href="my_applications.php" style="background:#2f3f52; color:#fff;">My Applications</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>My Applications</h1>
            <div class="subtitle">All your rental applications</div>
        </div>

        <?php if ($msg): ?>
            <?php
                $alert_text = '';
                $alert_class = '';
                if ($msg == 'applied') $alert_text = 'Application submitted successfully!';
                elseif ($msg == 'already_applied') { $alert_text = 'You have already applied to this rental.'; $alert_class = 'error'; }
                elseif ($msg == 'canceled') $alert_text = 'Application canceled successfully.';
                elseif ($msg == 'no_application') { $alert_text = 'No application found to cancel.'; $alert_class = 'error'; }
            ?>
            <div class="alert <?= $alert_class ?>"><?= $alert_text ?></div>
        <?php endif; ?>

        <div class="applications-grid">
            <?php while ($app = $applications->fetch_assoc()): ?>
                <div class="application-card">
                    <img src="http://127.0.0.1:8000/media/<?= $app['image'] ?>">

                    <div class="application-info">
                        <a href="view_rental.php?id=<?= $app['rental_id'] ?>" class="application-title">
                            <?= $app['title'] ?>
                        </a>

                        <div class="application-price">₱<?= $app['price'] ?> / month</div>

                        <?php if ($app['message']): ?>
                            <div class="application-message">
                                <strong>Your message:</strong><br>
                                <?= nl2br(htmlspecialchars($app['message'])) ?>
                            </div>
                        <?php endif; ?>

                        <div class="application-date">
                            Applied on: <?= date('M d, Y', strtotime($app['date'])) ?>
                        </div>

                        <div class="application-status">
                            Status:
                            <?php
                                $status = $app['status'];
                                if ($status == 'pending') echo '<span class="status-pending">Pending</span>';
                                elseif ($status == 'approved') echo '<span class="status-approved">Approved</span>';
                                elseif ($status == 'rejected') echo '<span class="status-rejected">Rejected</span>';
                            ?>
                        </div>

                        <?php if ($status == 'pending'): ?>
                            <a class="cancel-btn" href="cancel_application.php?id=<?= $app['rental_id'] ?>"
                               onclick="return confirm('Are you sure you want to cancel your application?');">
                                Cancel Application
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($applications->num_rows == 0): ?>
                <p>No applications yet.</p>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>
