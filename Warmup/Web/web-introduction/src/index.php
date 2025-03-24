<?php
$nginx_config = file_get_contents('/etc/nginx/nginx.conf');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Security Training Ground</title>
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
        h1, h2, h3 {
            color: #343a40;
        }
        .hint {
            background-color: #e2f3fc;
            border-left: 4px solid #17a2b8;
            padding: 10px 15px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center mb-4">Web Security Training Ground</h1>
                        <p class="lead">Welcome to this interactive learning environment where you can practice various web security vulnerabilities in a safe, controlled setting.</p>
                        
                        <div class="challenge-section">
                            <h2>Challenge 1: Nginx Configuration Bypass</h2>
                            <p>Your first task is to bypass the Nginx configuration that blocks direct access to the admin panel.</p>
                            
                            <div class="hint">
                                <h4>Current Nginx Configuration:</h4>
                                <pre><code><?php echo htmlspecialchars($nginx_config); ?></code></pre>
                            </div>
                            
                            <h4>Explanation:</h4>
                            <p>If you look at the Nginx config above, you'll notice the following rule:</p>
                            <pre><code>location = /admin.php {
    return 403;
}</code></pre>
                            
                            <p>This rule blocks direct access to <code>/admin.php</code>, but there's a vulnerability in how Nginx processes URLs.</p>
                            
                            <div class="hint">
                                <h4>Hint:</h4>
                                <p>Try accessing <code>/admin.php/anything.php</code> instead. Nginx's location matching is specific about how it handles paths, and this bypass works because the configured block only matches the exact path <code>/admin.php</code> and not paths that start with <code>/admin.php/</code>.</p>
                                <p>Meanwhile, PHP will still process this as <code>admin.php</code> because the PHP handler ignores anything after the filename.</p>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="/admin.php/bypass.php" class="btn btn-primary">Try the bypass</a>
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