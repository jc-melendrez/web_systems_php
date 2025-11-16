<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Applications</title>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: #f3f0eb;
    color: #333;
}

.header {
    background: #4b2e83;
    padding: 18px 30px;
    color: white;
    font-size: 22px;
    font-weight: bold;
}

.container {
    width: 92%;
    margin: 30px auto;
}

.title {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 20px;
}

.app-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 0 6px rgba(0,0,0,0.08);
    padding: 22px;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.app-info {
    width: 70%;
}

.app-info h3 {
    margin: 0 0 8px 0;
    font-size: 19px;
}

.app-info p {
    margin: 4px 0;
    font-size: 14px;
    color: #5c5248;
}

.status {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
}

.pending {
    background: #f7e9b5;
    color: #6d5e1f;
}

.approved {
    background: #b7f2c2;
    color: #1e6d35;
}

.rejected {
    background: #f4c1b3;
    color: #8c3a26;
}

.app-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.app-actions a {
    text-decoration: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    color: white;
}

.view-btn {
    background: #4b2e83;
}

.cancel-btn {
    background: #d63031;
}
</style>

</head>
<body>

<div class="header">EasyRentals</div>

<div class="container">

    <div class="title">My Applications</div>

    <div class="app-card">
        <div class="app-info">
            <h3>2-Bedroom Apartment in Makati</h3>
            <p>Status: <span class="status pending">Pending</span></p>
            <p>Date Applied: November 10, 2025</p>
        </div>
        <div class="app-actions">
            <a href="#" class="view-btn">View Application</a>
            <a href="#" class="cancel-btn">Cancel Application</a>
        </div>
    </div>

    <div class="app-card">
        <div class="app-info">
            <h3>Studio Unit in Pasig</h3>
            <p>Status: <span class="status approved">Approved</span></p>
            <p>Date Applied: November 6, 2025</p>
        </div>
        <div class="app-actions">
            <a href="#" class="view-btn">View Application</a>
            <a href="#" class="cancel-btn">Cancel Application</a>
        </div>
    </div>

    <div class="app-card">
        <div class="app-info">
            <h3>3-Bedroom Condo in BGC</h3>
            <p>Status: <span class="status rejected">Rejected</span></p>
            <p>Date Applied: October 29, 2025</p>
        </div>
        <div class="app-actions">
            <a href="#" class="view-btn">View Application</a>
            <a href="#" class="cancel-btn">Cancel Application</a>
        </div>
    </div>

</div>

</body>
</html>
