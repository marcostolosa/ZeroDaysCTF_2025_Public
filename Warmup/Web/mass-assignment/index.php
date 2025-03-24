<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION["username"])) {
    // User is not logged in, show login form
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
        // Process login
        $username = $_POST["username"];
        $password = $_POST["password"];
        
        // Define valid users (in a real system, this would be in a database)
        $valid_users = [
            "guest" => "084e0343a0486ff05530df6c705c8bb4", // md5 hash of "guest"
            "ted" => "994dcc3b5aa765d61d8327deb882cf00"    // Ted's secret password
        ];
        
        // Check credentials
        if (isset($valid_users[$username]) && $valid_users[$username] === md5($password)) {
            // Login successful
            $_SESSION = $_POST;
            if($username === "ted") {
                $_SESSION['role'] = "admin";
            }
            // Redirect to self to avoid form resubmission
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit();
        } else {
            $login_error = "Invalid username or password";
        }
    }
    // Display login form
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Craggy Island Parish - Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Craggy Island Parish</h1>
            </div>
        </header>
        
        <div class="container">
            <div class="login-form">
                <h2>Login to View Mass Times</h2>
                
                <?php if (isset($login_error)): ?>
                    <div class="error-message"><?php echo $login_error; ?></div>
                <?php endif; ?>
                
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" name="login" class="submit-btn">Login</button>
                </form>
                
                <div class="parish-info">
                    <p>For parish access, use guest/guest</p>
                    <p>For administrator access, please contact Father Ted</p>
                </div>
            </div>
        </div>
        
        <footer>
            <p>Craggy Island Parish &copy; <?php echo date('Y'); ?></p>
            <p>Address: St. Kevin's Church, Craggy Island, Ireland</p>
            <p>Contact: 01-234-5678 | parish@craggyisland.ie</p>
        </footer>
    </body>
    </html>
    <?php
    exit();
}

$username = $_SESSION["username"];
$role = $_SESSION["role"] ?? "user";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Craggy Island Parish - Mass Times</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    if (isset($_GET['source'])) {
        highlight_file(__FILE__);
        exit();
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        echo '<script>window.location.href = "/";</script>';
        exit();
    }
    ?>
    
    <header>
        <div class="container">
            <h1>Craggy Island Parish</h1>
        </div>
    </header>
    
    <div class="container">
        <div class="welcome-message">
            Welcome, <?php echo $username; ?>!
        </div>
        
        <div class="content">
            <div class="parish-image">
                <img src="banner.jpg" alt="Craggy Island Church" />
            </div>
            
            <?php
            if ($role === "admin") {
                if (file_exists("/flag.txt")) {
                    $flag = file_get_contents("/flag.txt");
                    echo "<div class='flag'><strong>Flag:</strong> " . htmlspecialchars($flag) . "</div>";
                } else {
                    echo "<div class='flag'>Flag file not found.</div>";
                }
                
                echo "<div class='admin-section'>
                    <h2>Administrator Panel</h2>
                    <p>Use this area to update mass times and parish announcements.</p>
                </div>";
            } else {
                echo "<div class='mass-times'>
                    <h2>Mass Times</h2>
                    <table>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Notes</th>
                        </tr>
                        <tr>
                            <td>Monday</td>
                            <td>8:00 AM</td>
                            <td>Morning Prayer follows</td>
                        </tr>
                        <tr>
                            <td>Tuesday</td>
                            <td>No Mass</td>
                            <td>Father Ted's day off</td>
                        </tr>
                        <tr>
                            <td>Wednesday</td>
                            <td>7:00 PM</td>
                            <td>Confessions available before Mass</td>
                        </tr>
                        <tr>
                            <td>Thursday</td>
                            <td>9:00 AM</td>
                            <td>Rosary Group after Mass</td>
                        </tr>
                        <tr>
                            <td>Friday</td>
                            <td>9:30 AM</td>
                            <td>Adoration until noon</td>
                        </tr>
                        <tr>
                            <td>Saturday (Vigil)</td>
                            <td>6:00 PM</td>
                            <td>Father Dougal preaching</td>
                        </tr>
                        <tr>
                            <td>Sunday</td>
                            <td>9:00 AM, 11:00 AM, 5:30 PM</td>
                            <td>Tea and biscuits after 11 AM Mass</td>
                        </tr>
                    </table>
                    
                    <div class='special-notice'>
                        <h3>This Week's Parish Announcements</h3>
                        <p>The annual Craggy Island Fundraising Festival will take place next weekend. All parishioners are encouraged to attend and bring baked goods for the parish sale.</p>
                        <p>Father Ted and Father Dougal request volunteers for the church cleaning rota. Please see Mrs. Doyle after Mass to sign up.</p>
                        <p>The parish raffle will be drawn this Sunday after the 11 AM Mass. First prize is a trip to Kilkelly.</p>
                        <p>Choir practice on Thursday at 7 PM. New members welcome!</p>
                    </div>
                </div>";
            }
            ?>
            
            <div style="text-align: center;">
                <a href="?logout=1" class="logout">Logout</a>
                <a href="?source=1" class="source-link">View Source Code</a>
            </div>
        </div>
        
        <footer>
            <p>Craggy Island Parish &copy; <?php echo date('Y'); ?></p>
            <p>Address: St. Kevin's Church, Craggy Island, Ireland</p>
            <p>Contact: 01-234-5678 | parish@craggyisland.ie</p>
        </footer>
    </div>
</body>
</html>