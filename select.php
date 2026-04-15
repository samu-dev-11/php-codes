<?php
// select.php

// 1. Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

// 2. Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Build the SQL query
$sql = "SELECT * FROM students"; // default: select all

// Optional filters
$student_id = $_GET['id'] ?? null;
$class_id = $_GET['class_id'] ?? null;

if ($student_id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif ($class_id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE class_id = ?");
    $stmt->bind_param("s", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // No filter, select all
    $result = $conn->query($sql);
}

// 5. Display the results
if ($result->num_rows > 0) {
    echo "<h2>Student Records</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Full Name</th><th>Gender</th><th>Age</th><th>Class ID</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['fullname']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['age']}</td>
                <td>{$row['class_id']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}

// 6. Close connection
if (isset($stmt)) $stmt->close();
$conn->close();
?>