<!DOCTYPE html>
<html> 
<head> 
    <!-- Orbitron for body -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <!-- Cinzel Decorative for header -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">

    <title>Loki's Trick Shop</title>
    <style>
        /* BODY */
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

        /* Loki mask watermark (always visible) */
        body::before {
            content: "";
            background: url("loki_mask.jpg") no-repeat center;
            background-size: 400px;
            opacity: 0.4;       /* subtle */
            position: fixed;     /* fixed, stays when scrolling */
            top: 300px;
            left: 50%;
            transform: translateX(-50%); /* center horizontally */
            width: 400px; 
            height: 400px;
            z-index: -1;         /* behind everything */
            pointer-events: none; /* won't interfere with clicks */
        }

        /* HEADER */
        h1 {
            font-family: 'Cinzel Decorative', cursive;
            color: #a2dac4;
            font-size: 56px;
            margin-bottom: 20px;
            text-shadow: 0 0 8px #b3a70b, 0 0 15px #00ff9d;
        }

        /* Intro paragraph */
        .intro {
            font-size: 22px;
            margin-bottom: 20px;
            color: #ffd700;
            text-shadow: 0 0 5px #ffb700;
        }

        /* LORE paragraphs */
        .lore {
            font-size: 22px;
            max-width: 800px;
            margin: 40px auto;
            color: #e0e0e0;
            font-style: italic;
            line-height: 1.8;
            text-align: center;
            text-shadow: 0 0 8px #00ffcc, 0 0 15px #008877;
        }

        /* NAVIGATION BAR */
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

        /* FADE-IN ANIMATION */
        .fade {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s ease-out forwards;
        }

        /* Staggered animation delay */
        h1.fade { animation-delay: 0.5s; }
        .intro.fade { animation-delay: 1s; }
        nav.fade { animation-delay: 1.5s; }
        .lore.fade:nth-of-type(1) { animation-delay: 2s; }
        .lore.fade:nth-of-type(2) { animation-delay: 2.5s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>

<body> 

    <h1 class="fade">Welcome to Loki's Trick Shop!</h1>

    <p class="intro fade">The shop of mischief and chaos. Can you find all the secrets?</p>

    <!-- NAVIGATION BAR right after intro -->
    <nav class="fade">
        <a href="search.php">Search Products</a>
        <a href="review.php">Leave a Review</a>
        <a href="upload.php">Upload Your Image</a>
        <a href="reset.php">Reset Password</a>
    </nav>

    <p class="lore fade">
        "Step carefully, mortal. Every product in this shop comes with a price—some in gold, some in secrets. 
        Loki delights in riddles, tricks, and games. To the clever one who uncovers the hidden paths, 
        rewards await... but beware, not every secret is meant to be found."
    </p>

    <p class="lore fade">
        "Some say the rarest items are hidden in plain sight. Only the sharp-eyed and cunning will uncover 
        the runes that reveal their secrets. Every click, every hover, every step in this shop is a test— 
        will you pass Loki’s games, or become just another lost soul in his hall of tricks?"
    </p>
   
</body>
</html>
