<?php
session_start();

// Session timeout (e.g., 30 minutes)
$timeout_duration = 1800; // 30 minutes in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout_duration)) {
    session_unset();
    session_destroy();
    header("Location: login.php?message=Session+timed+out.+Please+login+again");
    exit;
}
$_SESSION['last_activity'] = time(); // Update last activity time

// Check if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

// Hardcoded credentials (replace with database check in production)
$admin_username = "Thodufeel";
$admin_password = "B#h2uR!i";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Example database-driven authentication (commented out)
    /*
    include 'db_connect.php';
    $stmt = $conn->prepare("SELECT username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['last_activity'] = time();
            header("Location: admin.php");
            exit;
        }
    }
    $stmt->close();
    $conn->close();
    $error = "Invalid username or password";
    */

    // Hardcoded credential check
    if ($username === $admin_username && $password === $admin_password) {
        session_regenerate_id(true); // Prevent session fixation
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username; // Store username for tracking
        $_SESSION['last_activity'] = time(); // Set last activity time
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<link rel="icon" type="image/x-icon" href="image/logoo.png">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3080bb">
    <title>thodufeel</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Kite+One&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #3080bb;
            color: #eee;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            text-align: center;
        }

        .navbar {
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            max-width: 1050px;
            margin: auto;
            padding: 0 20px;
        }

        .nav-container .logo h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 24px;
            color: white;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }

        .menu-items {
            display: flex;
            list-style: none;
        }

        .menu-items li {
            margin-left: 20px;
        }

        .menu-items a {
            text-decoration: none;
            color: white;
            font-size: 1rem;
            font-weight: 500;
            transition: 0.3s;
        }

        .menu-items a:hover {
            color: #3050bb;
            font-weight: 600;
        }

        .logo img {
            height: 155px;
            width: auto;
            margin-top: 10px;
        }

        #toggle {
            display: none;
        }

        .hamburger-lines {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            height: 20px;
            width: 30px;
            cursor: pointer;
        }

        .hamburger-lines span {
            background: white;
            height: 3px;
            width: 100%;
            border-radius: 5px;
            transition: all 0.3s ease-in-out;
        }

        @media (max-width: 768px) {
            .hamburger-lines {
                display: flex;
            }

            .menu-items {
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background-color: rgba(51, 51, 51, 0.5);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                flex-direction: column;
                align-items: center;
                padding: 20px 0;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .menu-items li {
                margin: 15px 0;
            }

            #toggle:checked ~ .menu-items {
                transform: translateX(0);
            }

            #toggle:checked ~ .hamburger-lines .line1 {
                transform: rotate(45deg) translate(5px, 5px);
            }

            #toggle:checked ~ .hamburger-lines .line2 {
                opacity: 0;
            }

            #toggle:checked ~ .hamburger-lines .line3 {
                transform: rotate(-45deg) translate(6px, -6px);
            }
        }

        .logo-bg {
            position: absolute;
            color: white;
            opacity: 0.1;
            font-family: 'Dancing Script', cursive;
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
        }

        .logo1 { top: 10%; left: 5%; font-size: 30px; transform: rotate(-10deg); }
        .logo2 { top: 30%; left: 20%; font-size: 45px; transform: rotate(5deg); }
        .logo3 { top: 60%; left: 10%; font-size: 35px; transform: rotate(-5deg); }
        .logo4 { top: 80%; left: 40%; font-size: 50px; transform: rotate(10deg); }
        .logo5 { top: 15%; left: 70%; font-size: 25px; transform: rotate(-7deg); }
        .logo6 { top: 50%; left: 80%; font-size: 40px; transform: rotate(12deg); }

        .container {
            position: relative;
            z-index: 1;
            margin-top: 100px;
            width: 100%;
            max-width: 500px;
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            animation: fadeIn 1s ease-in-out;
            backdrop-filter: blur(6px);
            margin-left: auto;
            margin-right: auto;
        }

        .mac-header {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .mac-header span {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            display: inline-block;
        }

        .red { background-color: #3080bb; }
        .yellow { background-color: rgb(252, 251, 250); }
        .green { background-color: #3080bb; }

        .welcome-text {
            margin-bottom: 20px;
            animation: bounceIn 1s;
            font-size: 1.6rem;
        }

        .error, .message {
            color: #ff4444;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        .message {
            color: #1e90ff;
        }

        .login-form label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 14px;
            color: #ccc;
            text-align: left;
        }

        .login-form input {
            width: 100%;
            padding: 12px;
            background-color: #111;
            color: #fff;
            border: 1px solid #444;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s;
            font-family: 'Kite One', sans-serif;
        }

        .login-form input:focus {
            border-color: #1e90ff;
        }

        .login-form button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: linear-gradient(to right, #1e3a8a, #274fc7);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 25px;
            cursor: pointer;
            box-shadow: 0 0 12px rgba(39, 79, 199, 0.6);
            animation: pulse 2s infinite;
            font-family: 'Poppins', sans-serif;
        }

        .login-form button:hover {
            background: linear-gradient(to right, #274fc7, #1e3a8a);
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 12px rgba(39, 79, 199, 0.6); }
            50% { box-shadow: 0 0 20px rgba(39, 79, 199, 0.9); }
            100% { box-shadow: 0 0 12px rgba(39, 79, 199, 0.6); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes bounceIn {
            0% { transform: scale(0.9); opacity: 0; }
            60% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); }
        }

        @media (max-width: 480px) {
            .welcome-text { font-size: 18px; }
            .login-form input, .login-form button { font-size: 14px; padding: 10px; }
            .logo-bg { font-size: 16px !important; }
        }

        .footer {
            margin: 30px auto;
            padding-top: 20px;
            border-top: 1px solid #222;
            font-size: 13px;
            text-align: center;
            width: 100%;
            max-width: 600px;
        }

        .footer a {
            color: rgb(12, 46, 80);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <input type="checkbox" id="toggle" />
            <label for="toggle" class="hamburger-lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </label>
            <div class="logo">
                <a href="https://www.instagram.com/thodufeel/" target="_blank" rel="noopener noreferrer">
                    <img src="image/logo.png" alt="Memes Portal Logo" />
                </a>
            </div>
            <ul class="menu-items">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="javascript:void(0);" onclick="window.history.back();">Go Back</a></li>
            </ul>
        </div>
    </nav>

    <div class="logo-bg logo1">thodufeel</div>
    <div class="logo-bg logo2">thodufeel</div>
    <div class="logo-bg logo3">thodufeel</div>
    <div class="logo-bg logo4">thodufeel</div>
    <div class="logo-bg logo5">thodufeel</div>
    <div class="logo-bg logo6">thodufeel</div>

    <div class="container">
        <div class="mac-header">
            <span class="red"></span>
            <span class="yellow"></span>
            <span class="green"></span>
        </div>
        <h2 class="welcome-text">Admin Login</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['message'])): ?>
            <p class="message"><?php echo htmlspecialchars(urldecode($_GET['message'])); ?></p>
        <?php endif; ?>
        <form class="login-form" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>
    </div>

    <div class="footer">
        <p>© 2025 <a href="https://instagram.com/thodufeel" target="_blank">thodufeel</a>. All rights reserved.</p>
    </div>
</body>
</html>