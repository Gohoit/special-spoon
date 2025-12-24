<?php

// ====== SETTINGS ======

define('ADMIN_PASSWORD', 'fampdeloneri78');  // Your password

define('DIR', __DIR__);

$file = DIR . "/config.json";

// Create default config if missing

if (!file_exists($file)) {

    $default = [

        "status" => "ON",

        "off_url" => "",

        "numbers" => ["919876543210","918765432109","917654321098","919567890123","918765432198","917890123456","919012345678","918345678901"]

    ];

    file_put_contents($file, json_encode($default, JSON_PRETTY_PRINT));

}

function load_config() { global $file; return json_decode(file_get_contents($file), true); }

function save_config($c) { global $file; file_put_contents($file, json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); }

// ====== ADMIN PANEL ======

session_start();

if (isset($_GET['admin'])) {

    if (!isset($_SESSION['admin_logged_in'])) {

        if (isset($_POST['password']) && $_POST['password'] === ADMIN_PASSWORD) {

            $_SESSION['admin_logged_in'] = true;

        } else {

            echo '<h2>Admin Login</h2><form method="post"><input type="password" name="password" placeholder="Password" required><button>Login</button></form>';

            exit;

        }

    }

    $config = load_config();

    $saved = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_config'])) {

        $config['status'] = ($_POST['status'] === "ON") ? "ON" : "OFF";

        $config['off_url'] = trim($_POST['off_url']);

        $lines = array_filter(array_map('trim', explode("\n", $_POST['numbers'])));

        $numbers = [];

        foreach ($lines as $line) {

            $digits = preg_replace('/\D+/', '', $line);

            if ($digits !== "" && strlen($digits) >= 10) $numbers[] = $digits;

        }

        $config['numbers'] = array_values(array_unique($numbers));

        save_config($config);

        $saved = true;

    }

    $config = load_config();

    ?>

    <!DOCTYPE html><html><head><title>Admin</title><meta name="viewport" content="width=device-width,initial-scale=1"></head>

    <body style="font-family:Arial;padding:20px;max-width:600px;margin:auto;">

    <h2>WhatsApp Redirect Admin</h2>

    <?php if($saved) echo '<p style="color:green;">Saved!</p>'; ?>

    <form method="post">

        <p><strong>Status:</strong><br>

        <label><input type="radio" name="status" value="ON" <?=($config['status']=='ON'?'checked':'')?>> ON (WhatsApp)</label><br>

        <label><input type="radio" name="status" value="OFF" <?=($config['status']=='OFF'?'checked':'')?>> OFF (Custom URL)</label></p>

        <p><strong>OFF URL:</strong><br><input type="url" name="off_url" value="<?=htmlspecialchars($config['off_url'])?>" style="width:100%;"></p>

        <p><strong>Numbers (one per line):</strong><br>

        <textarea name="numbers" rows="12" style="width:100%;"><?=htmlspecialchars(implode("\n",$config['numbers']))?></textarea></p>

        <button type="submit" name="save_config" style="padding:10px 20px;">Save Changes</button>

    </form>

    <hr><p><a href="./">View Page</a> | <a href="?logout=1">Logout</a></p>

    <?php if(isset($_GET['logout'])){session_destroy();header("Location: ?admin");} ?>

    </body></html>

    <?php

    exit;

}

// ====== MAIN PAGE WITH HOLOGRAPHIC MATRIX UI ======

$config = load_config();

if ($config['status'] === "OFF" && !empty($config['off_url'])) { header("Location: ".$config['off_url']); exit; }

$numbers = $config['numbers'];

if (empty($numbers)) die("No numbers yet. <a href='?admin'>Add in Admin</a>");

$random = $numbers[array_rand($numbers)];

$wa_link = "https://wa.me/".$random;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Chat on WhatsApp</title>

<style>

  @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap');

  body {

    margin: 0;

    font-family: 'Orbitron', monospace;

    background: #000;

    color: #00ff41;

    display: flex;

    align-items: center;

    justify-content: center;

    height: 100vh;

    text-align: center;

    overflow: hidden;

    position: relative;

  }

  /* Matrix digital rain background */

  .matrix-bg {

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    height: 100%;

    opacity: 0.05;

    z-index: -1;

    font-size: 14px;

    line-height: 1;

    animation: matrixRain 10s linear infinite;

    background: repeating-linear-gradient(

      0deg,

      transparent,

      transparent 2px,

      rgba(0, 255, 65, 0.02) 2px,

      rgba(0, 255, 65, 0.02) 4px

    );

  }

  @keyframes matrixRain {

    0% { transform: translateY(100vh) skewX(-15deg); }

    100% { transform: translateY(-100%) skewX(-15deg); }

  }

  .matrix-bg::before {

    content: '101010 010101 111000 001110 100001 011011 110100 000111 101010 010101';

    white-space: nowrap;

    animation: scrollMatrix 20s linear infinite;

    color: rgba(0, 255, 65, 0.03);

  }

  @keyframes scrollMatrix {

    0% { transform: translateX(100vw); }

    100% { transform: translateX(-100%); }

  }

  /* Holographic grid overlay */

  .holo-grid {

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    height: 100%;

    background-image:

      linear-gradient(rgba(0,255,65,0.05) 1px, transparent 1px),

      linear-gradient(90deg, rgba(0,255,65,0.05) 1px, transparent 1px);

    background-size: 50px 50px;

    opacity: 0.03;

    z-index: -1;

    animation: gridScan 4s linear infinite;

  }

  @keyframes gridScan {

    0% { background-position: 0 0, 0 0; }

    100% { background-position: 50px 50px, 50px 50px; }

  }

  .box {

    background: rgba(0, 0, 0, 0.9);

    padding: 50px 30px;

    border-radius: 25px;

    max-width: 450px;

    box-shadow: 

      0 0 30px rgba(0, 255, 65, 0.3),

      inset 0 0 30px rgba(0, 255, 65, 0.05);

    border: 1px solid rgba(0, 255, 65, 0.2);

    position: relative;

    animation: holoFlicker 3s ease-in-out infinite alternate;

    backdrop-filter: blur(5px);

  }

  @keyframes holoFlicker {

    0% { opacity: 0.95; border-color: rgba(0, 255, 65, 0.2); box-shadow: 0 0 30px rgba(0, 255, 65, 0.3); }

    100% { opacity: 1; border-color: rgba(0, 255, 65, 0.4); box-shadow: 0 0 50px rgba(0, 255, 65, 0.5), 0 0 70px rgba(0, 255, 65, 0.2); }

  }

  .logo {

    font-size: 100px;

    margin-bottom: 20px;

    text-shadow: 

      0 0 5px rgba(0, 255, 65, 0.5),

      0 0 10px rgba(0, 255, 65, 0.3),

      0 0 15px rgba(0, 255, 65, 0.2);

    animation: holoShimmer 2s ease-in-out infinite;

    color: #00ff41;

  }

  @keyframes holoShimmer {

    0%, 100% { transform: scale(1); filter: hue-rotate(0deg); }

    50% { transform: scale(1.02); filter: hue-rotate(90deg); }

  }

  h1 {

    font-size: 32px;

    margin: 15px 0;

    text-shadow: 

      0 0 3px rgba(0, 255, 65, 0.5),

      0 0 6px rgba(0, 255, 65, 0.3),

      0 0 9px rgba(0, 255, 65, 0.2);

    animation: holoShimmer 2.5s ease-in-out infinite;

    color: #00ff41;

  }

  .timer {

    font-size: 90px;

    font-weight: 900;

    margin: 30px 0;

    letter-spacing: 8px;

    text-shadow: 

      0 0 5px rgba(0, 191, 255, 0.5),

      0 0 10px rgba(0, 191, 255, 0.3),

      0 0 15px rgba(0, 191, 255, 0.2),

      0 0 20px rgba(0, 191, 255, 0.1);

    animation: matrixGlitch 1s ease-in-out infinite alternate;

    color: #00bfff;

    background: linear-gradient(45deg, #00ff41, #00bfff, #ff00ff);

    -webkit-background-clip: text;

    -webkit-text-fill-color: transparent;

    background-clip: text;

  }

  @keyframes matrixGlitch {

    0% { transform: translate(0); }

    10% { transform: translate(-1px, 1px); }

    20% { transform: translate(1px, -1px); }

    30%, 100% { transform: translate(0); }

  }

  .btn {

    background: linear-gradient(45deg, rgba(0, 255, 65, 0.1), rgba(0, 191, 255, 0.1));

    color: #00ff41;

    padding: 18px 40px;

    border-radius: 50px;

    font-size: 22px;

    text-decoration: none;

    display: inline-block;

    margin-top: 25px;

    font-weight: bold;

    border: 1px solid rgba(0, 255, 65, 0.3);

    cursor: pointer;

    box-shadow: 

      0 0 10px rgba(0, 255, 65, 0.2),

      0 0 20px rgba(0, 191, 255, 0.1);

    animation: holoShimmer 3s ease-in-out infinite;

    transition: all 0.3s;

    opacity: 0.7;

    pointer-events: none; /* Initially disabled */

  }

  .btn.enabled {

    opacity: 1;

    pointer-events: auto;

    cursor: pointer;

  }

  .btn:hover {

    transform: scale(1.05);

    box-shadow: 0 0 20px rgba(0, 255, 65, 0.3), 0 0 30px rgba(0, 191, 255, 0.2);

    background: linear-gradient(45deg, rgba(0, 255, 65, 0.2), rgba(0, 191, 255, 0.2));

  }

  p {

    font-size: 18px;

    margin: 10px 0;

    opacity: 0.8;

    color: #00ff41;

    text-shadow: 0 0 3px rgba(0, 255, 65, 0.3);

  }

  /* Holographic particles */

  .holo-particle {

    position: absolute;

    width: 2px;

    height: 2px;

    background: rgba(0, 255, 65, 0.4);

    border-radius: 50%;

    animation: holoFloat 8s linear infinite;

    box-shadow: 0 0 5px rgba(0, 255, 65, 0.5);

  }

  .holo-particle:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }

  .holo-particle:nth-child(2) { top: 30%; right: 15%; animation-delay: 2s; }

  .holo-particle:nth-child(3) { bottom: 30%; left: 20%; animation-delay: 4s; }

  .holo-particle:nth-child(4) { bottom: 10%; right: 10%; animation-delay: 6s; }

  @keyframes holoFloat {

    0% { transform: translateY(0) scale(0); opacity: 0; }

    10% { opacity: 0.5; }

    90% { opacity: 0.5; }

    100% { transform: translateY(-100vh) scale(1); opacity: 0; }

  }

</style>

</head>

<body>

  <div class="matrix-bg"></div>

  <div class="holo-grid"></div>

  <div class="holo-particle"></div>

  <div class="holo-particle"></div>

  <div class="holo-particle"></div>

  <div class="holo-particle"></div>

  <div class="box">

    <div class="logo">💬</div>

    <h1>We're Live!</h1>

    <p>Connecting you in</p>

    <div class="timer" id="cd">40</div>

    <p>Redirecting to WhatsApp chat...</p>

    <a href="<?= $wa_link ?>" class="btn" id="chatBtn">Start Chat →</a>

  </div>

<script>

let sec = 40;

const el = document.getElementById('cd');

const btn = document.getElementById('chatBtn');

const timer = setInterval(() => {

  sec--;

  el.textContent = sec;

  if (sec <= 0) { 

    clearInterval(timer); 

    btn.classList.add('enabled');

    // Auto-redirect after enabling button

    setTimeout(() => { location.href = "<?= $wa_link ?>"; }, 1000);

  }

}, 1000);

</script>

</body>

</html>