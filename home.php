<?php
session_start();
include 'db.php';
$page_title = "Welcome to EasyRentals – Find Your Next Home";

$sql = "SELECT * FROM rentals WHERE status = 'available'";
$stmt = $conn->prepare($sql);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to EasyRentals – Find Your Next Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            color: #333;
        }
        header {
            background-color: #4a4e69;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            background: #6d6875;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 15px 0;
            display: inline-block;
            font-weight: 500;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }
        .hero {
            background: #ede8e4;
            padding: 50px 20px;
            text-align: center;
        }
        .hero h2 {
            margin: 0;
            color: #4a4e69;
        }
        .hero p {
            color: #555;
            font-size: 1.1em;
        }
        .rentals {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px 15px;
        }
        .rental-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 300px;
            margin: 10px;
            padding: 15px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .rental-card:hover {
            transform: scale(1.02);
        }
        .rental-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }
        .rental-card h3 {
            margin: 10px 0 5px;
            color: #4a4e69;
            font-size: 1.2em;
        }
        .rental-card p {
            color: #555;
            font-size: 0.95em;
        }
        footer {
            background: #4a4e69;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to EasyRentals – Find Your Next Home</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="browse.php">Browse Rentals</a></li>
            <li><a href="apply.php">Apply Now</a></li>

            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="hero">
        <h2>Find Your Perfect Rental Home</h2>
        <p>Browse affordable apartments, cozy houses, and luxury rentals in your area.</p>
    </div>

    <section class="rentals">
        <?php 
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()){
            echo "<div class='rental-card'>
                <img src='http://localhost:8000/media/". $row['image'] ."' alt='Property Picture'>
                <h3>". $row['title'] ."</h3>
                <p>" .$row['description'] .", ₱".$row['price']."/month</p>
            </div> ";
        }
        ?>
    </section>

    <footer>
        <p>&copy; 2025 EasyRentals. All rights reserved.</p>
    </footer>
</body>
</html>
