<?php
// upload.php - intentionally simple insecure upload simulation
$flag = "flag{THM_UPLOAD_SECRET}";

// simple uploads directory (ensure folder exists with write permission)
$uploadDir = __DIR__ . "/uploads/";
if(!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

$info = "";
if(isset($_FILES['image'])){
    $name = $_FILES['image']['name'];
    $tmp  = $_FILES['image']['tmp_name'];

    // naive check: only blocks .php by extension but can be bypassed
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    // intentionally weak: allows many types and trusts filename
    if($ext === "php") {
        $info = "PHP uploads are not allowed.";
    } else {
        // save file (vulnerable to filename tricks)
        $dest = $uploadDir . basename($name);
        if(move_uploaded_file($tmp, $dest)){
            $info = "Uploaded: $name";

            // intentional challenge: special filename reveals flag
            if($name === "loki_secret.png" || $name === "flag.png"){
                $info .= "<br><strong style='color:#ffd700'>Upload trick successful! Flag: $flag</strong>";
            }

            // simulate insecure direct access: show link to uploaded file (dangerous in real sites)
            $info .= "<br><a href='uploads/" . rawurlencode(basename($name)) . "' target='_blank'>Open uploaded file</a>";
        } else {
            $info = "Upload failed (move_uploaded_file).";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Upload Image — Loki's Trick Shop</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">

 <style>
    body{ font-family:'Orbitron',Arial; text-align:center;
      background: url("loki_bg.jpg") repeat top left; color:#eee; padding:40px; position:relative;}
    body::before{ content:""; background:url("loki.jpg") no-repeat center; background-size:400px;
      opacity:0.12; position:fixed; top:300px; left:50%; transform:translateX(-50%); width:400px;height:400px; z-index:-1; pointer-events:none;}
    h1{ font-family:'Cinzel Decorative',cursive; color:#a2dac4; font-size:40px; text-shadow:0 0 8px #d6d30eff;}
    nav{ margin:20px 0; }
    nav a{ margin:0 10px; padding:8px 14px; color:#ffa500; border:2px solid #ffa500; border-radius:6px; text-decoration:none;}
    .box{ max-width:800px; margin:18px auto; text-align:left; padding:18px; background: rgba(255,255,255,0.02); border-radius:8px;}
    textarea{ width:100%; min-height:120px; padding:8px; border-radius:6px; border:2px solid #ffa500; background:#111; color:#fff;}
    .note{ color:#ffd700; margin-top:12px; font-style:italic;}
  </style>
</head>
<body>
  <h1>Upload an Image</h1>
   <nav>
     <a href="index.php">Home</a>
        <a href="search.php">Search Products</a>
        <a href="review.php">Leave a Review</a>
        <a href="upload.php">Upload Your Image</a>
        <a href="reset.php">Reset Password</a>
  </nav>

  <div class="box">
    <p>Upload a product image.</p>

    <form method="POST" enctype="multipart/form-data">
      <input type="file" name="image" accept="image/*"><br>
      <input type="submit" value="Upload Image">
    </form>

    <div style="margin-top:16px; color:#ffd700;">
      <?php echo $info; ?>
    </div>

    <p style="font-style:italic; color:#cfcfcf;">Hint: try uploading a file named <code>loki_secret.png</code> or <code>flag.png</code>.</p>
  </div>
</body>
</html>
