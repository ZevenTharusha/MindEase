<?php
/**
 * Anonymous School Support Chat - Setup Script
 * 
 * This script helps you set up the application for the first time.
 * Run this script in your browser to configure the application.
 */

// Check if already configured
if (file_exists(__DIR__ . '/php/env.php')) {
    echo '<h2>Application Already Configured</h2>';
    echo '<p>The application appears to be already configured. If you need to reconfigure, please delete <code>php/env.php</code> and run this script again.</p>';
    echo '<p><a href="index.php">Go to Application</a></p>';
    exit;
}

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        // Database configuration
        $db_host = $_POST['db_host'] ?? '';
        $db_name = $_POST['db_name'] ?? '';
        $db_user = $_POST['db_user'] ?? '';
        $db_pass = $_POST['db_pass'] ?? '';
        
        if (empty($db_host) || empty($db_name) || empty($db_user)) {
            $error = 'Please fill in all required database fields.';
        } else {
            // Test database connection
            try {
                $pdo = new PDO(
                    "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
                    $db_user,
                    $db_pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
                
                // Test if we can create tables
                $pdo->exec("CREATE TABLE IF NOT EXISTS setup_test (id INT)");
                $pdo->exec("DROP TABLE setup_test");
                
                // Save database config
                $_SESSION['setup_db'] = [
                    'db_host' => $db_host,
                    'db_name' => $db_name,
                    'db_user' => $db_user,
                    'db_pass' => $db_pass
                ];
                
                $step = 2;
                $success = 'Database connection successful!';
                
            } catch (PDOException $e) {
                $error = 'Database connection failed: ' . $e->getMessage();
            }
        }
    } elseif ($step == 2) {
        // Application configuration
        $app_name = $_POST['app_name'] ?? 'Anonymous School Support Chat';
        $app_url = $_POST['app_url'] ?? '';
        $gemini_key = $_POST['gemini_key'] ?? '';
        $counselor_code = $_POST['counselor_code'] ?? 'counselor2024';
        
        if (empty($app_url)) {
            $error = 'Please provide the application URL.';
        } else {
            // Create environment file
            $env_content = "<?php\nreturn [\n";
            $env_content .= "    // Database Configuration\n";
            $env_content .= "    'db_host' => '" . addslashes($_SESSION['setup_db']['db_host']) . "',\n";
            $env_content .= "    'db_name' => '" . addslashes($_SESSION['setup_db']['db_name']) . "',\n";
            $env_content .= "    'db_user' => '" . addslashes($_SESSION['setup_db']['db_user']) . "',\n";
            $env_content .= "    'db_pass' => '" . addslashes($_SESSION['setup_db']['db_pass']) . "',\n";
            $env_content .= "    'db_port' => 3306,\n";
            $env_content .= "    'db_charset' => 'utf8mb4',\n\n";
            $env_content .= "    // Google Gemini API (Optional)\n";
            $env_content .= "    'GEMINI_API_KEY' => '" . addslashes($gemini_key) . "',\n\n";
            $env_content .= "    // Application Settings\n";
            $env_content .= "    'APP_NAME' => '" . addslashes($app_name) . "',\n";
            $env_content .= "    'APP_URL' => '" . addslashes($app_url) . "',\n";
            $env_content .= "    'APP_ENV' => 'development',\n\n";
            $env_content .= "    // Security Settings\n";
            $env_content .= "    'SESSION_TIMEOUT' => 3600,\n";
            $env_content .= "    'PASSWORD_MIN_LENGTH' => 6,\n";
            $env_content .= "    'USERNAME_MIN_LENGTH' => 3,\n";
            $env_content .= "    'USERNAME_MAX_LENGTH' => 20,\n\n";
            $env_content .= "    // Chat Settings\n";
            $env_content .= "    'MESSAGE_EXPIRY_DAYS' => 7,\n";
            $env_content .= "    'AI_AUTO_REPLY_MINUTES' => 5,\n";
            $env_content .= "    'ONLINE_TIMEOUT_MINUTES' => 10,\n\n";
            $env_content .= "    // Counselor Access Code\n";
            $env_content .= "    'COUNSELOR_ACCESS_CODE' => '" . addslashes($counselor_code) . "',\n";
            $env_content .= "];\n";
            
            if (file_put_contents(__DIR__ . '/php/env.php', $env_content)) {
                // Import database schema
                try {
                    $pdo = new PDO(
                        "mysql:host={$_SESSION['setup_db']['db_host']};dbname={$_SESSION['setup_db']['db_name']};charset=utf8mb4",
                        $_SESSION['setup_db']['db_user'],
                        $_SESSION['setup_db']['db_pass']
                    );
                    
                    $sql_file = __DIR__ . '/php/db/create_users_table.sql';
                    if (file_exists($sql_file)) {
                        $sql = file_get_contents($sql_file);
                        $pdo->exec($sql);
                        $success = 'Database schema imported successfully!';
                    }
                    
                    $step = 3;
                    
                } catch (PDOException $e) {
                    $error = 'Failed to import database schema: ' . $e->getMessage();
                }
            } else {
                $error = 'Failed to create configuration file. Please check file permissions.';
            }
        }
    }
}

// Start session for setup data
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Anonymous School Support Chat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .setup-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        
        .setup-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .setup-header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .setup-header p {
            color: #666;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }
        
        .step.active {
            background: #667eea;
            color: white;
        }
        
        .step.completed {
            background: #4caf50;
            color: white;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group .help-text {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .setup-complete {
            text-align: center;
        }
        
        .setup-complete h2 {
            color: #4caf50;
            margin-bottom: 20px;
        }
        
        .setup-complete .btn {
            display: inline-block;
            width: auto;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1>Anonymous School Support Chat</h1>
            <p>Setup Wizard</p>
        </div>
        
        <div class="step-indicator">
            <div class="step <?= $step >= 1 ? 'active' : '' ?>">1</div>
            <div class="step <?= $step >= 2 ? 'active' : '' ?>">2</div>
            <div class="step <?= $step >= 3 ? 'completed' : '' ?>">3</div>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <?php if ($step == 1): ?>
            <h2>Step 1: Database Configuration</h2>
            <p>Please provide your MySQL database credentials.</p>
            
            <form method="POST">
                <div class="form-group">
                    <label for="db_host">Database Host</label>
                    <input type="text" id="db_host" name="db_host" value="localhost" required>
                    <div class="help-text">Usually 'localhost' or '127.0.0.1'</div>
                </div>
                
                <div class="form-group">
                    <label for="db_name">Database Name</label>
                    <input type="text" id="db_name" name="db_name" value="school_support_chat" required>
                    <div class="help-text">Create this database in your MySQL server</div>
                </div>
                
                <div class="form-group">
                    <label for="db_user">Database Username</label>
                    <input type="text" id="db_user" name="db_user" value="root" required>
                </div>
                
                <div class="form-group">
                    <label for="db_pass">Database Password</label>
                    <input type="password" id="db_pass" name="db_pass">
                    <div class="help-text">Leave empty if no password is set</div>
                </div>
                
                <button type="submit" class="btn">Test Connection & Continue</button>
            </form>
            
        <?php elseif ($step == 2): ?>
            <h2>Step 2: Application Configuration</h2>
            <p>Configure your application settings.</p>
            
            <form method="POST">
                <div class="form-group">
                    <label for="app_name">Application Name</label>
                    <input type="text" id="app_name" name="app_name" value="Anonymous School Support Chat" required>
                </div>
                
                <div class="form-group">
                    <label for="app_url">Application URL</label>
                    <input type="url" id="app_url" name="app_url" value="<?= 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) ?>" required>
                    <div class="help-text">The URL where your application will be accessed</div>
                </div>
                
                <div class="form-group">
                    <label for="gemini_key">Google Gemini API Key (Optional)</label>
                    <input type="text" id="gemini_key" name="gemini_key">
                    <div class="help-text">Required for AI counselor features. Get one from <a href="https://makersuite.google.com/app/apikey" target="_blank">Google AI Studio</a></div>
                </div>
                
                <div class="form-group">
                    <label for="counselor_code">Counselor Access Code</label>
                    <input type="text" id="counselor_code" name="counselor_code" value="counselor2024" required>
                    <div class="help-text">Code required for counselor registration</div>
                </div>
                
                <button type="submit" class="btn">Complete Setup</button>
            </form>
            
        <?php elseif ($step == 3): ?>
            <div class="setup-complete">
                <h2>✅ Setup Complete!</h2>
                <p>Your Anonymous School Support Chat application has been successfully configured.</p>
                
                <h3>Default Accounts</h3>
                <p><strong>No default counselors created.</strong></p>
                <p><strong>ℹ️ Note:</strong> Add counselors manually through the admin interface or registration.</p>
                
                <h3>Next Steps</h3>
                <ul style="text-align: left; margin: 20px 0;">
                    <li>Set up a cron job to run <code>php/cron/cleanup.php</code> every 5 minutes</li>
                    <li>Configure your web server properly</li>
                    <li>Set up SSL certificate for production</li>
                    <li>Regularly backup your database</li>
                </ul>
                
                <a href="index.php" class="btn">Go to Application</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
