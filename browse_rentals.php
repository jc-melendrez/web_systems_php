<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_name = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$sql_base = "FROM rentals WHERE 1";
$params = [];
$types = "";

if (isset($_POST['submit'])) {
    $query = $_POST['query'];
    $min_price = $_POST['min_price'];
    $max_price = $_POST['max_price'];

    if (!empty($query)) {
        $sql_base .= " AND title LIKE ?";
        $params[] = "%".$query."%";
        $types .= "s";
    }

    if (!empty($min_price)) {
        $sql_base .= " AND price >= ?";
        $params[] = $min_price;
        $types .= "i";
    }

    if (!empty($max_price)) {
        $sql_base .= " AND price <= ?";
        $params[] = $max_price;
        $types .= "i";
    }
}

$sql_count = "SELECT COUNT(*) ".$sql_base;
$stmt = $conn->prepare($sql_count);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$stmt->bind_result($total_rows);
$stmt->fetch();
$stmt->close();

$total_pages = max(1, ceil($total_rows / $limit));

$sql_data = "SELECT * ".$sql_base." LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($sql_data);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Browse Rentals - EasyRentals</title>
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

.search-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}
.search-filters input {
    padding: 11px 14px;
    border-radius: 10px;
    border: 1px solid #cfd8dc;
    font-size: 14px;
    flex: 1;
}
.search-filters button {
    padding: 12px 18px;
    background: #1f2d3d;
    border: none;
    border-radius: 10px;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: 0.2s;
}
.search-filters button:hover {
    background: #2f3f52;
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

.pagination {
    margin-top: 30px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.pagination a {
    padding: 10px 14px;
    background: #1f2d3d;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.2s;
}
.pagination a:hover {
    background: #2f3f52;
}
.pagination .active {
    background: #2f3f52;
}
</style>
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2><a href="home.php" style="display:block; color:inherit; text-decoration:none; font-size: 23px">EasyRentals</a></h2>
        <a href="#" class="active-link">Browse Rentals</a>
        <a href="my_applications.php">My Applications</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Browse Rentals</h1>
            <div class="subtitle">Find your next home</div>
        </div>

        <form class="search-filters" method="post">
            <input type="text" name="query" placeholder="Search by title...">
            <input type="number" name="min_price" placeholder="Min price">
            <input type="number" name="max_price" placeholder="Max price">
            <button type="submit" name="submit">Search</button>
        </form>

        <div class="rentals-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="rental-card">
                    <img src="http://127.0.0.1:8000/media/<?= $row['image'] ?>">
                    <div class="rental-info">
                        <div class="rental-title">
                            <a href="view_rental.php?id=<?= $row['rental_id'] ?>">
                                <?= $row['title'] ?>
                            </a>
                        </div>
                        <div class="rental-price">₱<?= $row['price'] ?> / month</div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                $active = ($i == $page) ? "active" : "";
                echo "<a class='$active' href='?page=$i'>$i</a>";
            }
            if ($page < $total_pages) {
                echo "<a href='?page=".($page+1)."'>Next</a>";
            }
            ?>
        </div>

    </div>
</div>

</body>
</html>
