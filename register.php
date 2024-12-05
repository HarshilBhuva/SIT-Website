<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sittest";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request to register user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve email and password from POST data
    $email = $_POST['email'];
    $password = $_POST['password'];


    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Store email and hashed password in the database
    $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "User registered successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close MySQL connection
$conn->close();
?>
