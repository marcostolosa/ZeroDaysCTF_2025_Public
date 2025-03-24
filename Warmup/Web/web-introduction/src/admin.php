<?php
session_start();

// DB connection
$conn = new mysqli('db', 'vulnuser', 'vulnpass', 'vulnapp');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";
$query_displayed = "";
$logged_in = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Vulnerable SQL query (intentional for educational purposes)
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    
    // Show the query that was executed
    $query_displayed = htmlspecialchars($sql);
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        // Login successful
        $_SESSION['admin'] = true;
        $_SESSION['username'] = $username;
        
        // Redirect to dashboard
        header("Location: /dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 40px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .login-form {
            max-width: 450px;
            margin: 0 auto;
        }
        .challenge-section {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin: 20px 0;
        }
        .query-display {
            background-color: #f1f1f1;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
            overflow-x: auto;
        }
        .hint {
            background-color: #e2f3fc;
            border-left: 4px solid #17a2b8;
            padding: 10px 15px;
            margin: 15px 0;
        }
        .congrats {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            padding: 10px 15px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center mb-4">Admin Login</h1>
                        
                        <div class="congrats mb-4">
                            <h4>Congratulations!</h4>
                            <p>You've successfully bypassed the Nginx configuration. Now you need to log in as the admin user.</p>
                        </div>
                        
                        <div class="challenge-section">
                            <h2>Challenge 2: SQL Injection</h2>
                            <p>The database has a single user with username "admin" and a randomized password that can't be guessed. You'll need to use SQL injection to bypass authentication.</p>
                            
                            <div class="hint">
                                <h4>Hint:</h4>
                                <p>Look at how the SQL query is constructed. Can you manipulate the input to change the logic of the query?</p>
                                <p>Common SQL injection techniques include:</p>
                                <ul>
                                    <li>Using quotes to break out of strings</li>
                                    <li>Using comments (-- or #) to ignore the rest of the query</li>
                                    <li>Using OR statements to make conditions always true</li>
                                </ul>
                            </div>
                            
                            <div class="login-form">
                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                
                                <form method="post" action="">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Login</button>
                                    </div>
                                </form>
                                
                                <?php if ($query_displayed): ?>
                                    <div class="query-display">
                                        <h5>Query sent to database:</h5>
                                        <code><?php echo $query_displayed; ?></code>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>