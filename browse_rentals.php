<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Rentals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f0eb;
            color: #333;
        }

        .container {
            width: 92%;
            margin: auto;
            padding-top: 20px;
        }

        .welcome {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .subtitle {
            font-size: 15px;
            opacity: 0.8;
            margin-bottom: 20px;
        }

        .search-box {
            width: 100%;
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #d4cdc3;
            border-radius: 8px;
            font-size: 15px;
            background: #faf8f5;
        }

        .search-box button {
            background: #c7b9a6;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            color: white;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 25px;
        }

        .action-card {
            background: #fff;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 6px rgba(0,0,0,0.08);
            transition: 0.2s;
        }

        .action-card:hover {
            transform: translateY(-2px);
        }

        .action-card a {
            font-size: 15px;
            font-weight: bold;
            color: #4b2e83;
            text-decoration: none;
        }

        .listings-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .rentals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
            justify-items: start;
        }

        .rental-card {
            background: #ffffff;
            width: 100%;
            height: 300px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        .rental-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .rental-info {
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .rental-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .rental-price {
            font-size: 14px;
            color: #74685b;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="welcome">Welcome, User 👋</div>
    <div class="subtitle">Find your next home with ease</div>

    <div class="search-box">
        <input type="text" placeholder="Search rentals...">
        <button>Search</button>
    </div>

    <div class="quick-actions">
        <div class="action-card"><a href="#">Browse Rentals</a></div>
        <div class="action-card"><a href="#">My Applications</a></div>
        <div class="action-card"><a href="#">Profile</a></div>
        <div class="action-card"><a href="#">Logout</a></div>
    </div>

    <div class="listings-title">Latest Rentals</div>

    <div class="rentals-grid">
        <div class="rental-card">
            <img src="https://via.placeholder.com/300x210" alt="Property Picture">
            <div class="rental-info">
                <div class="rental-title">Cozy Apartment</div>
                <div class="rental-price">₱15,000 / month</div>
            </div>
        </div>
        <div class="rental-card">
            <img src="https://via.placeholder.com/300x210" alt="Property Picture">
            <div class="rental-info">
                <div class="rental-title">Modern Condo</div>
                <div class="rental-price">₱22,500 / month</div>
            </div>
        </div>
        <div class="rental-card">
            <img src="https://via.placeholder.com/300x210" alt="Property Picture">
            <div class="rental-info">
                <div class="rental-title">Spacious House</div>
                <div class="rental-price">₱35,000 / month</div>
            </div>
        </div>
        <div class="rental-card">
            <img src="https://via.placeholder.com/300x210" alt="Property Picture">
            <div class="rental-info">
                <div class="rental-title">Studio Loft</div>
                <div class="rental-price">₱12,000 / month</div>
            </div>
        </div>
    </div>

</div>
</body>
</html>
