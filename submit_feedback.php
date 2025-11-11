<?php
// Include the database connection file
include 'db_config.php';

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get data from the form (and sanitize it)
    // Using trim() to remove any accidental whitespace
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $rating = trim($_POST['rating']);
    $feedback = trim($_POST['feedback']);

    // 2. Prepare the SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO feedback (name, mobile, rating, feedback) VALUES (?, ?, ?, ?)");
    
    // 3. Bind the variables to the statement
    // "ssis" means:
    // s = string (for name)
    // s = string (for mobile)
    // i = integer (for rating)
    // s = string (for feedback)
    $stmt->bind_param("ssis", $name, $mobile, $rating, $feedback);

    // 4. Execute the statement and check for success
    if ($stmt->execute()) {
        // Success! Redirect back to the feedback page with a success message.
        header("Location: senapati.html?status=success");
    } else {
        // Error! Redirect back with an error message.
        header("Location: senapati.html?status=error");
    }

    // 5. Close the statement and connection
    $stmt->close();
    $conn->close();

} else {
    // If someone tries to access this file directly, redirect them.
    header("Location: senapati.html");
}
exit(); // Always call exit() after a header redirect
?>