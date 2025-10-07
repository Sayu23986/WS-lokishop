<?php
// reset.php - intentionally weak reset token logic for CTF (fixed)

$flag = "flag{THM_PWD_SECRET}";

// predictable token generator
function make_pwd($user){
    return base64_encode("reset:" . $user);
}

// users in the system
$users = ["alice","bob","admin"];

$msg = "";

// check if both user and token are submitted
if (isset($_GET['user']) && isset($_GET['token'])) {
    $user = $_GET['user'];
    $token = $_GET['token'];

    // check if user exists
    if (!in_array($user, $users, true)) {
        $msg = "<p>Unknown user.</p>";
    } else {
        // check if token is correct (predictable or magic)
        if ($token === make_pwd($user) || $token === "bWFnaWM6bG9raQ==") {
            $safe_user = htmlspecialchars($user, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $msg = "<p style='color:#ffd700; font-weight:bold;'>Password reset allowed for $safe_user — Flag: $flag</p>";
        } else {
            $msg = "<p>Invalid token for " . htmlspecialchars($user, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ".</p>";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Reset Password — Loki's Trick Shop</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">
  <style>
    body{ font-family:'Orbitron',Arial; text-align:center; background: url("loki_bg.jpg") repeat top left; color:#eee; padding:40px;}
    body::before{ content:""; background:url("loki.jpg") no-repeat center; background-size:400px; opacity:0.12; position:fixed; top:300px; left:50%; transform:translateX(-50%); width:400px;height:400px; z-index:-1; pointer-events:none;}
    h1{ font-family:'Cinzel Decorative',cursive; color:#a2dac4; font-size:40px; text-shadow:0 0 8px #00ff9d;}
    nav{ margin:20px 0; }
    nav a{ margin:0 10px; padding:8px 14px; color:#ffa500; border:2px solid #ffa500; border-radius:6px; text-decoration:none;}
    .box{ max-width:800px; margin:18px auto; text-align:left; padding:18px; background: rgba(255,255,255,0.02); border-radius:8px;}
    .note{ color:#ffd700; margin-top:12px; font-style:italic;}
  </style>
</head>
<body>
  <h1>Reset Password</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="search.php">Search Products</a>
    <a href="review.php">Leave a Review</a>
    <a href="upload.php">Upload Your Image</a>
    <a href="reset.php">Reset Password</a>
  </nav>

  <div class="box">
    <p>Enter the reset token you received via email.</p>
    <form method="GET">
      <label>Username:</label><br>
      <input type="text" name="user" placeholder="e.g. admin"><br><br>

      <label>Token:</label><br>
      <input type="text" name="token" placeholder="reset token (e.g. cmVzZXQ6YWRtaW4=)"><br><br>

      <input type="submit" value="Reset">
    </form>

    <div style="margin-top:16px;">
      <?php echo $msg; ?>
      <p style="color:#cfcfcf; margin-top:18px;">Hint: try token = <code><?php echo make_pwd('admin'); ?></code> or token = <code>bWFnaWM6bG9raQ==</code></p>
    </div>
  </div>
</body>
</html>
