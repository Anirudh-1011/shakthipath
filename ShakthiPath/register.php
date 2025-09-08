<?php
include 'db.php'; // Database connection file

// Enable full error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect form data safely
    $name = trim($_POST['name']);
    $gender = trim($_POST['gender']);
    $age = intval($_POST['age']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hashed password
    $disability = trim($_POST['disability']);

    // Check for duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        die("Duplicate entry not accepted.");
    }
    $check->close();

    // Insert new user into database
    $stmt = $conn->prepare("INSERT INTO users (name, gender, age, email, password, disability) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $name, $gender, $age, $email, $password, $disability);

    if ($stmt->execute()) {
        // Redirect to login page on success
        header("Location: login.html");
        exit();
    } else {
        die("Error inserting data: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

} else {
    die("Invalid request method.");
}
?>
