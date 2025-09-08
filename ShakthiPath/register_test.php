<?php
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<pre>";
    var_dump($_POST); // see what data is coming
    echo "</pre>";

    $name = $_POST['name'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $age = $_POST['age'] ?? 0;
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $disability = $_POST['disability'] ?? '';

    // Attempt insert
    $sql = "INSERT INTO users (name, gender, age, email, password, disability)
            VALUES ('$name', '$gender', $age, '$email', '$password', '$disability')";
    if ($conn->query($sql)) {
        echo "Inserted successfully!";
    } else {
        echo "Insert failed: " . $conn->error;
    }
}
?>
