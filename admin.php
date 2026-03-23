<?php
session_start();
session_regenerate_id(true); // Prevent session fixation attacks

// Session timeout (30 minutes)
$timeout_duration = 1800; // 30 minutes in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout_duration)) {
    session_unset();
    session_destroy();
    header("Location: login.php?message=Session+timed+out.+Please+login+again");
    exit;
}
$_SESSION['last_activity'] = time(); // Update last activity time

// Authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php?redirect=admin&message=Please+login+to+access+the+admin+panel");
    exit;
}

include 'db_connect.php';

// Handle delete request for submissions
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM submissions WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        header("Location: admin.php?status=deleted");
    } else {
        header("Location: admin.php?status=error&message=Failed+to+delete+submission");
    }
    $stmt->close();
}

// Handle delete request for contact submissions
if (isset($_GET['delete_contact_id'])) {
    $delete_id = intval($_GET['delete_contact_id']);
    $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        header("Location: admin.php?status=contact_deleted");
    } else {
        header("Location: admin.php?status=error&message=Failed+to+delete+contact+entry");
    }
    $stmt->close();
}

// Fetch all submissions
$result = $conn->query("SELECT id, name, thoughts FROM submissions");
$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

// Fetch all contact submissions
$contact_result = $conn->query("SELECT id, name, email, subject, message, submitted_at FROM contact_submissions");
$contact_entries = [];
while ($row = $contact_result->fetch_assoc()) {
    $contact_entries[] = $row;
}

// Get total entry counts
$total_entries = $conn->query("SELECT COUNT(*) as count FROM submissions")->fetch_assoc()['count'];
$total_contact_entries = $conn->query("SELECT COUNT(*) as count FROM contact_submissions")->fetch_assoc()['count'];

$conn->close();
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
            justify-content: flex-start;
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
            max-width: 900px;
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

        .logout {
            display: inline-block;
            margin-bottom: 20px;
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout:hover {
            color: #3050bb;
            font-weight: 600;
        }

        .total-entries {
            font-size: 1rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.4rem;
            color: #fff;
            margin: 20px 0;
            text-align: left;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #111;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
        }

        th {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-weight: 600;
        }

        td {
            color: #eee;
            font-family: 'Kite One', sans-serif;
        }

        .delete-btn {
            color: #ff4444;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .delete-btn:hover {
            color: #ff6666;
            text-decoration: underline;
        }

        .no-entries {
            font-size: 1rem;
            color: #ccc;
            text-align: center;
            margin-top: 20px;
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
            table { font-size: 14px; }
            th, td { padding: 8px; }
            .logo-bg { font-size: 16px !important; }
        }

        .footer {
            margin: 30px auto;
            padding-top: 20px;
            border-top: 1px solid #222;
            font-size: 13px;
            text-align: center;
            width: 100%;
            max-width: 900px;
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
                <li><a href="textbox.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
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
        <h2 class="welcome-text">Admin Panel - Manage Submissions</h2>
        <p><a href="logout.php" class="logout">Logout</a></p>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'deleted'): ?>
                <p class="success">Submission deleted successfully!</p>
            <?php elseif ($_GET['status'] == 'contact_deleted'): ?>
                <p class="success">Contact entry deleted successfully!</p>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <p class="error"><?php echo htmlspecialchars(urldecode($_GET['message'] ?? 'Unknown error')); ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Thoughts Submissions Section -->
        <h3 class="section-title">Thoughts Submissions</h3>
        <p class="total-entries">Total Entries: <?php echo htmlspecialchars($total_entries); ?></p>
        <?php if (empty($entries)): ?>
            <p class="no-entries">No thought submissions found.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Thoughts</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($entry['id']); ?></td>
                        <td><?php echo htmlspecialchars($entry['name']); ?></td>
                        <td><?php echo htmlspecialchars($entry['thoughts']); ?></td>
                        <td>
                            <a href="admin.php?delete_id=<?php echo $entry['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this submission?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <!-- Contact Submissions Section -->
        <h3 class="section-title">Contact Submissions</h3>
        <p class="total-entries">Total Entries: <?php echo htmlspecialchars($total_contact_entries); ?></p>
        <?php if (empty($contact_entries)): ?>
            <p class="no-entries">No contact submissions found.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($contact_entries as $entry): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($entry['id']); ?></td>
                        <td><?php echo htmlspecialchars($entry['name']); ?></td>
                        <td><?php echo htmlspecialchars($entry['email']); ?></td>
                        <td><?php echo htmlspecialchars($entry['subject']); ?></td>
                        <td><?php echo htmlspecialchars($entry['message']); ?></td>
                        <td><?php echo htmlspecialchars($entry['submitted_at']); ?></td>
                        <td>
                            <a href="admin.php?delete_contact_id=<?php echo $entry['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this contact entry?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>© 2025 <a href="https://instagram.com/thodufeel" target="_blank">thodufeel</a>. All rights reserved.</p>
    </div>

    <script>
        // Handle URL cleanup after showing success/error message
        if (window.location.search.includes('status=')) {
            window.history.replaceState({}, document.title, 'admin.php');
        }
    </script>
</body>
</html>