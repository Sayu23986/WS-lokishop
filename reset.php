<?php
// reset.php - intentionally weak reset token logic for CTF
$flag = "flag{THM_PWD_SECRET}";

// Example (insecure) reset token logic:
// token is simply base64 of "reset:"+username — predictable
function make_pwd($user){
    return base64_encode("reset:" . $user);
}

// The 'admin' account exists for challenge demo
$users = ["alice","bob","admin"];

$msg = "";
if(isset($_GET['token']) && isset($_GET['user'])){
    $user = $_GET['user'];
    $token = $_GET['token'];

    // insecure validation: accepts any valid base64 token pattern or exact admin token
    if($token === make_pwd($user) || $token === "bWFnaWM6bG9raQ=="){ // magic token example
        $msg = "<p style='color:#ffd700; font-weight:bold;'>Password reset allowed for $user — Flag: $flag</p>";
    } else {
        $msg = "<p>Invalid token for $user.</p>";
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
    body{ font-family:'Orbitron',Arial; text-align:center;
      background: url("loki_bg.jpg") repeat top left; color:#eee; padding:40px; position:relative;}
    body::before{ content:""; background:url("loki.jpg") no-repeat center; background-size:400px;
      opacity:0.12; position:fixed; top:300px; left:50%; transform:translateX(-50%); width:400px;height:400px; z-index:-1; pointer-events:none;}
    h1{ font-family:'Cinzel Decorative',cursive; color:#a2dac4; font-size:40px; text-shadow:0 0 8px #00ff9d;}
    nav{ margin:20px 0; }
    nav a{ margin:0 10px; padding:8px 14px; color:#ffa500; border:2px solid #ffa500; border-radius:6px; text-decoration:none;}
    .box{ max-width:800px; margin:18px auto; text-align:left; padding:18px; background: rgba(255,255,255,0.02); border-radius:8px;}
    textarea{ width:100%; min-height:120px; padding:8px; border-radius:6px; border:2px solid #ffa500; background:#111; color:#fff;}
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
      <label>username:</label><br>
      <input type="text" name="user" placeholder="e.g. admin"><br><br>
      <label>password:</label><br>
      <input type="text" name="password" placeholder="password"><br><br>
      <input type="submit" value="Reset">
    </form>

    <div style="margin-top:16px;">
      <?php echo $msg; ?>

      <p style="color:#cfcfcf; margin-top:18px;">Hint: try password = <code><?php echo make_pwd('admin'); ?></code> or password = <code>bWFnaWM6bG9raQ==</code></p>
    </div>
  </div>
</body>
</html>

