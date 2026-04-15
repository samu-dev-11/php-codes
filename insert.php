<?php
// submit.php

// 1. Database configuration
$servername = "localhost";    // Usually 'localhost'
$username = "root";           // Your DB username
$password = "";               // Your DB password
$dbname = "school";           // Your database name

// 2. Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $class_id = $_POST['class_id'];

    // 5. Prepare and bind SQL statement
    $stmt = $conn->prepare("INSERT INTO students (fullname, gender, age, class_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $fullname, $gender, $age, $class_id);
    
    // 6. Execute the statement
    if ($stmt->execute()) {
        echo "New student inserted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // 7. Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>