<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input to prevent XSS
    $name = htmlspecialchars(trim($_POST['name']));
    $thoughts = htmlspecialchars(trim($_POST['thoughts']));

    // Validate input
    if (empty($name) || empty($thoughts)) {
        header("Location: texbox.php?status=error&message=All+fields+are+required");
        exit;
    }







    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO submissions (name, thoughts) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $thoughts);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: textbox.php?status=success");
    } else {
        header("Location: textbox.php?status=error&message=Database+error");
    }







    
    $stmt->close();
}

$conn->close();
ob_end_flush();

 

?>