<?php
    session_start();
    include 'db.php';
    if(!isset($_SESSION['username'])){
        header("Location: index.php");
        exit;
    }

    $rental_id = $_GET['id'];

    $sql = "SELECT * FROM rentals WHERE rental_id = ? ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $rental_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Charming Family Home | EasyRentals</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
      color: #333;
    }
    header {
      background-color: #2c3e50;
      color: white;
      padding: 20px 0;
      text-align: center;
    }
    nav ul {
      list-style: none;
      padding: 0;
      display: flex;
      justify-content: center;
      background: #34495e;
      margin: 0;
    }
    nav ul li {
      margin: 0 15px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      padding: 15px 0;
      display: inline-block;
    }
    nav ul li a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .rental-image {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    h1 {
      margin-top: 0;
      color: #2c3e50;
    }
    .price {
      font-size: 24px;
      color: #27ae60;
      margin: 10px 0;
      font-weight: bold;
    }
    .location {
      font-style: italic;
      color: #666;
      margin-bottom: 20px;
    }
    .description {
      line-height: 1.6;
      margin-bottom: 30px;
    }
    .features {
      list-style: none;
      padding: 0;
      margin-bottom: 30px;
    }
    .features li {
      background: #ecf0f1;
      padding: 10px 15px;
      border-radius: 4px;
      margin-bottom: 8px;
      font-weight: 600;
      color: #34495e;
      display: inline-block;
      margin-right: 10px;
    }
    .apply-button {
      background-color: #2c3e50;
      color: white;
      padding: 15px 30px;
      text-decoration: none;
      border-radius: 5px;
      font-size: 16px;
      display: inline-block;
      transition: background-color 0.3s ease;
    }
    .apply-button:hover {
      background-color: #34495e;
    }
    footer {
      background: #2c3e50;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
    @media (max-width: 600px) {
      .features li {
        display: block;
        margin-right: 0;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>EasyRentals</h1>
  </header>

  <nav>
    <ul>
      <li><a href="#">Home</a></li>
      <li><a href="#">Browse Houses</a></li>
      <li><a href="#">List Your Property</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
  </nav>

  <main class="container">
    <img src="images/house1.jpg" alt="Charming Family Home" class="rental-image" />

    <h1><?php echo $row['title']?></h1>
    <p class="price">₱<?php echo $row['price']?> / month</p>
    <p class="location">Suburban neighborhood, Springfield</p>

    <p class="description">
      This beautiful 3-bedroom, 2-bathroom family home offers spacious living areas,
      a modern kitchen, and a large backyard perfect for entertaining. Close to
      schools, parks, and shopping centers, this rental is ideal for families seeking comfort and convenience.
    </p>

    <ul class="features">
      <li>3 Bedrooms</li>
      <li>2 Bathrooms</li>
      <li>Garage</li>
      <li>Garden</li>
      <li>Pet Friendly</li>
    </ul>

    <a href="application.php" class="apply-button">Apply Now</a>
  </main>

  <footer>
    <p>&copy; 2025 EasyRentals. All rights reserved.</p>
  </footer>
</body>
</html>
