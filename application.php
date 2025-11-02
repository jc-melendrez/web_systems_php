<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Rental Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background-color: #2c3e50; color: white; padding: 20px 0; text-align: center; }
        nav ul { list-style: none; padding: 0; display: flex; justify-content: center; background: #34495e; margin: 0; }
        nav ul li { margin: 0 15px; }
        nav ul li a { color: white; text-decoration: none; padding: 15px 0; display: inline-block; }
        nav ul li a:hover { text-decoration: underline; }

        .hero {
            background: #ecf0f1;
            padding: 40px;
            text-align: center;
        }

        .hero h2 { margin: 0; }

        .form-container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-container h3 {
            margin-top: 0;
            color: #2c3e50;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group button {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-group button:hover {
            background: #34495e;
        }

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Dream Rentals</h1>
    </header>

    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Listings</a></li>
            <li><a href="#">Apply</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>

    <section class="hero">
        <h2>Rental Application Form</h2>
        <p>Fill in the details below to apply for your desired rental property.</p>
    </section>

    <section class="form-container">
        <h3>Application Details</h3>
        <form>
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="property">Property Interested In</label>
                <select id="property" name="property" required>
                    <option value="">-- Select Property --</option>
                    <option value="house1">2 Bedroom Apartment - Downtown</option>
                    <option value="house2">3 Bedroom House - Suburbs</option>
                    <option value="house3">Studio Loft - City Center</option>
                </select>
            </div>

            <div class="form-group">
                <label for="moveDate">Desired Move-in Date</label>
                <input type="date" id="moveDate" name="moveDate" required>
            </div>

            <div class="form-group">
                <label for="message">Additional Information</label>
                <textarea id="message" name="message" placeholder="Tell us a bit about yourself or ask any questions..."></textarea>
            </div>

            <div class="form-group">
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </section>

    <footer class="footer">
        <p>&copy; 2025 Dream Rentals. All rights reserved.</p>
    </footer>

</body>
</html>
