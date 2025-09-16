<?php
// Database connection details (default XAMPP MySQL)
$servername = "localhost";
$username = "root";  // Default XAMPP username
$password = "";      // Default XAMPP password (empty)
$dbname = "user_form";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$age = $_POST['age'];
$email = $_POST['email'];

// Prepared statement to insert data (prevents SQL injection)
$stmt = $conn->prepare("INSERT INTO users (name, age, email) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $name, $age, $email);  // s=string, i=integer, s=string

if ($stmt->execute()) {
        echo "Data inserted successfully!";  // Optional success message
    } else {
        echo "Error: " . $stmt->error;  // Show error if insertion fails
    }

$stmt->close();
$conn->close();

// Redirect back to form
header("Location: index.html");
exit();
?>