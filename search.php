<?php
$products = ["Loki Mask" , "Chaos amulet", "Trick coin"];
$flag = "flag{THM_SECRET_FOUND}";
$search = isset($_GET['q']) ? $_GET['q']: "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Loki's Trick shop - Search </title>
        <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Orbitron', Arial, sans-serif;
            text-align: center;
            background-image: url("loki_bg.jpg");
            background-repeat: repeat;
            background-position: top left;
            color: #eee;
            padding: 40px;
            position: relative;
        }

        body::before {
            content: "";
            background: url("loki.jpg") no-repeat center;
            background-size: 400px;
            opacity: 0.12;
            position: fixed;
            top: 300px;
            left: 50%;
            transform: translateX(-50%);
            width: 400px;
            height: 400px;
            z-index: -1;
            pointer-events: none;
        }

        h1 {
            font-family: 'Cinzel Decorative', cursive;
            color: #a2dac4;
            font-size: 50px;
            margin-bottom: 20px;
            text-shadow: 0 0 8px #b3a70b, 0 0 15px #00ff9d;
        }

        nav {
            margin: 30px 0;
        }

        nav a {
            display: inline-block;
            margin: 0 15px;
            padding: 10px 20px;
            font-size: 18px;
            color: #ffa500;
            text-decoration: none;
            border: 2px solid #ffa500;
            border-radius: 8px;
            text-shadow: 0 0 5px #ff8c00;
            transition: all 0.3s ease;
        }

        nav a:hover {
            color: #111;
            background-color: #ffa500;
            text-shadow: 0 0 10px #ffd580, 0 0 20px #ffaa33;
            transform: scale(1.05);
        }

        form input[type="text"] {
            padding: 10px;
            font-size: 16px;
            width: 250px;
            border-radius: 6px;
            border: 2px solid #ffa500;
            margin-right: 10px;
        }

        form input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 6px;
            border: 2px solid #ffa500;
            background-color: #111;
            color: #ffa500;
            cursor: pointer;
            transition: 0.3s;
        }

        form input[type="submit"]:hover {
            background-color: #ffa500;
            color: #111;
            transform: scale(1.05);
        }

        p {
            font-size: 20px;
            margin: 20px 0;
        }
    </style>
</head>

<body>

    <h1>Search Products</h1>

    <!-- Navigation -->
    <nav>
        <a href="index.php">Home</a>
        <a href="search.php">Search Products</a>
        <a href="review.php">Leave a Review</a>
        <a href="upload.php">Upload Your Image</a>
        <a href="reset.php">Reset Password</a>
    </nav>

    <!-- Search functionality -->
    <form method="GET">
        <input type="text" name="q" placeholder="Search product...">
        <input type="submit" value="Search">
    </form>

    <?php
    if($search){
        echo "<p>You searched for: $search</p>";

        // Vulnerable simulation: show flag for SQLi input
        if(stripos($search, "' OR '1'='1") !== false){
            echo "<p style='color:#ffd700; font-weight:bold;'>SQL Injection Successful! Flag: $flag</p>";
        } else {
            echo "<p>No products found.</p>";
        }
    }
  ?>

</body>
</html>