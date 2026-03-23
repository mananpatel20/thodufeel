<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = filter_var(trim($_POST['subject']), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST['message']), FILTER_SANITIZE_STRING);
    

    // Validate inputs
    if ($name && $email && $subject && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            header("Location: contact.php?status=success");
        } else {
            header("Location: contact.php?status=error&message=Failed+to+submit+message");
        }
        $stmt->close();
    } else {
        header("Location: contact.php?status=error&message=Invalid+input");
    }
} else {
    header("Location: contact.php?status=error&message=Invalid+request");
}

$conn->close();
?>