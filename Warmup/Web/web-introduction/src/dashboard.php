<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: index.php");
    exit;
}

$file_content = "";
$error_message = "";
$success_message = "";

if (isset($_GET['file'])) {
    $file = $_GET['file'];
    
    // "Security" measure - remove directory traversal attempts (vulnerable by design)
    $file = str_replace("../", "", $file);
    
    $file_path = "files/" . $file;
    
    if (file_exists($file_path)) {
        $file_content = htmlspecialchars(file_get_contents($file_path));
        $success_message = "File '$file' loaded successfully!";
    } else {
        $error_message = "File '$file' not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        pre {
            background-color: #f1f1f1;
            border-radius: 5px;
            padding: 15px;
            overflow-x: auto;
        }
        .challenge-section {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin: 20px 0;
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
        .file-content {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1>Admin Dashboard</h1>
                            <div>
                                <span class="badge bg-success me-2">Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
                            </div>
                        </div>
                        
                        <div class="congrats mb-4">
                            <h4>Congratulations!</h4>
                            <p>You've successfully logged in using SQL injection. Now for your final challenge!</p>
                        </div>
                        
                        <div class="challenge-section">
                            <h2>Challenge 3: Local File Disclosure</h2>
                            <p>This dashboard allows you to view files in the "files" directory. However, there's a vulnerability that could allow you to read any file on the system.</p>
                            <p>Your goal is to read the flag stored at <code>/flag.txt</code>.</p>
                            
                            <div class="hint">
                                <h4>Hint:</h4>
                                <p>The code uses <code>str_replace("../", "", $file)</code> to prevent directory traversal, but this protection can be bypassed.</p>
                                <p>Think about what happens if you use patterns like <code>..././</code> - after the replacement, you'll still have <code>../</code> in your string!</p>
                            </div>
                            
                            <form class="mb-4" method="get">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="file" placeholder="Enter filename (e.g., sample.txt)" 
                                           value="<?php echo isset($_GET['file']) ? htmlspecialchars($_GET['file']) : ''; ?>">
                                    <button class="btn btn-primary" type="submit">View File</button>
                                </div>
                                <div class="form-text">Try to view the sample file first: sample.txt</div>
                            </form>
                            
                            <?php if ($error_message): ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php endif; ?>
                            
                            <?php if ($success_message): ?>
                                <div class="alert alert-success"><?php echo $success_message; ?></div>
                            <?php endif; ?>
                            
                            <?php if ($file_content): ?>
                                <div class="file-content">
                                    <h5>File Content:</h5>
                                    <pre><?php echo $file_content; ?></pre>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>