<?php
// Same connection as submit.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all users
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>All Users</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["id"] . "</td><td>" . $row["name"] . "</td><td>" . $row["age"] . "</td><td>" . $row["email"] .  "</td></tr>";
    }
    echo "</table>";
} else {
    echo "No users found.";
}

$conn->close();
?>