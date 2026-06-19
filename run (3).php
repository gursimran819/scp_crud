<?php
// Replace with your actual details from CPanel
$servername = "localhost";
$username = "a30106696_hn"; // Make sure to include the prefix!
$password = "simran@123";
$database = "a30106696_hh"; // Make sure to include the prefix!

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create the SCP Foundation table
$sql = "CREATE TABLE scp_foundation (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scp_number VARCHAR(20) NOT NULL,
    object_class VARCHAR(50) NOT NULL,
    containment_procedures TEXT NOT NULL,
    description TEXT NOT NULL,
    clearance_level VARCHAR(20),
    image_url VARCHAR(255),
    date_added DATE DEFAULT CURRENT_DATE
)";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Success!</h2>";
    echo "<p>Table 'scp_foundation' created successfully.</p>";
} else {
    echo "<h2>❌ Error</h2>";
    echo "<p>Error creating table: " . $conn->error . "</p>";
}

$conn->close();
?>