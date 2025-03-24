<?php
session_start();

function generateCaptchaText() {
    return substr(str_shuffle("0123456789"), 0, 4);
}

function generateCaptchaImage($text) {
    $width = 150; 
    $height = 60;
    $image = imagecreatetruecolor($width, $height);
    
    $bgColor = imagecolorallocate($image, 255, 255, 255);
    $textColor = imagecolorallocate($image, 0, 0, 0);

    imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

    $font = __DIR__ . '/Arial.ttf';

    $fontSize = 24;
    $x = 20;
    $y = 40;

    for ($i = 0; $i < strlen($text); $i++) {
        $angle = rand(-10, 10);
        imagettftext($image, $fontSize, $angle, $x, $y, $textColor, $font, $text[$i]);
        $x += 25;
    }

    header("Content-Type: image/png");
    imagepng($image);
    imagedestroy($image);
}

if (isset($_GET['captcha'])) {
    generateCaptchaImage($_SESSION['current_captcha']);
    exit;
}

if (!isset($_SESSION['start_time'])) {
    $_SESSION['start_time'] = time();
    $_SESSION['captchas_solved'] = 0;
    $_SESSION['current_captcha'] = generateCaptchaText();
}

if (time() - $_SESSION['start_time'] > 300) {
    session_destroy();
    session_start();
    $_SESSION['start_time'] = time();
    $_SESSION['captchas_solved'] = 0;
    $_SESSION['current_captcha'] = generateCaptchaText();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['captcha']) && $_POST['captcha'] === $_SESSION['current_captcha']) {
        $_SESSION['captchas_solved']++;
        
        if ($_SESSION['captchas_solved'] > 100) {
            echo "<h1>Congratulations! Here is your flag:</h1>";
            echo "<pre>" . htmlentities(file_get_contents("/flag.txt")) . "</pre>";
            exit;
        }
        
        $_SESSION['current_captcha'] = generateCaptchaText();
    } else {
        session_destroy();
        session_start();
        $_SESSION['start_time'] = time();
        $_SESSION['captchas_solved'] = 0;
        $_SESSION['current_captcha'] = generateCaptchaText();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captcha Challenge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .captcha-container {
            text-align: center;
            background-color: white;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
        }
        .captcha-img, .main-img {
            max-width: 35%;
            height: auto;
        }
        .timer-text {
            font-weight: bold;
            font-size: 1.2rem;
            color: #333;
        }
        .captcha-input {
            margin-top: 20px;
            width: 80%;
            margin-bottom: 20px;
        }
        .submit-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="captcha-container">
        <h1>Captcha Challenge</h1>
        <img src="img.jpg" alt="Are you sure you're not a robot?" class="main-img">
        
        <p class="timer-text">Are you <?php echo str_repeat("really ", $_SESSION['captchas_solved']) ?>sure you're not a robot?</p>
        <p class="timer-text">Time Remaining: 
            <span id="time-remaining"><?php echo max(0, 180 - (time() - $_SESSION['start_time'])); ?></span> seconds
        </p>
        <p>Captchas Solved: <?php echo $_SESSION['captchas_solved']; ?>/100</p>
        
        <img src="?captcha=1" alt="Captcha Image" class="captcha-img">
        
        <form method="POST">
            <input type="text" name="captcha" required class="form-control captcha-input" placeholder="Enter captcha">
            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

    <script>
        let timeRemaining = <?php echo max(0, 180 - (time() - $_SESSION['start_time'])); ?>;
        
        const timerElement = document.getElementById('time-remaining');
        
        const timerInterval = setInterval(() => {
            timeRemaining--;
            timerElement.textContent = timeRemaining;
            if (timeRemaining <= 0) {
                clearInterval(timerInterval);
            }
        }, 1000);
    </script>
</body>
</html>
