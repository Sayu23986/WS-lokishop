<?php
// review.php - intentionally vulnerable (Reflected + DOM XSS demo)
$flag = "flag{THM_SECRET_REVIEW}";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Loki's Trick Shop — Reviews</title>

  <!-- Fonts like main site -->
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

  <h1>Leave a Review</h1>
  <nav>
     <a href="index.php">Home</a>
        <a href="search.php">Search Products</a>
        <a href="review.php">Leave a Review</a>
        <a href="upload.php">Upload Your Image</a>
        <a href="reset.php">Reset Password</a>
  </nav>

  <div class="box">
    <p>Share your thoughts about our items. Loki reads everything... carefully.</p>

    <!-- Reflected XSS form (server echoes the submitted value unsafely) -->
    <form method="POST" id="reviewForm">
      <label for="review">Write a review:</label><br>
      <textarea name="review" id="review"></textarea><br>
      <input type="submit" value="Submit review" />
    </form>

<?php
// Server-side reflection (vulnerable) - intentionally unsanitized
if(isset($_POST['review'])){
    $r = $_POST['review'];
    echo "<h3>Your review:</h3>";
    echo "<div id='server-review'>$r</div>";

    if (stripos($r, "<script") !== false) {
        echo "<p style='color:#ffd700; font-weight:bold;'>Reflected XSS detected — Flag: $flag</p>";
    }
}
?>

    <p class="note">Tip: Try a payload like <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code> in the box.</p>

    <hr>

   
    <div class="box" id="dom-output">
      <p>Visitor notes (DOM): <span id="domNotes"></span></p>
    </div>

    <p class="note">Note: This page intentionally has <strong>no CSP header</strong> so scripts injected can run. That is part of the challenge.</p>
  </div>

  <script>
    // DOM XSS (vulnerable): read fragment and write into DOM unsafely
    (function(){
        var hash = location.hash || "";
        if(hash.indexOf("msg=") !== -1){
            try {
                var msg = decodeURIComponent(hash.split("msg=")[1]);
                document.getElementById('domNotes').innerHTML = msg;

                if(msg.toLowerCase().indexOf("<script") !== -1){
                    var f = document.createElement('p');
                    f.style.color = "#ffd700";
                    f.style.fontWeight = "bold";
                    f.textContent = "DOM XSS Successful! Flag: " + "<?php echo $flag; ?>";
                    document.getElementById('dom-output').appendChild(f);
                }
            } catch(e){
                console.log("dom parsing error", e);
            }
        }
    })();
  </script>

</body>
</html>
