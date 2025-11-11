<?php
// Include the database connection file
include 'db_config.php';

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get data from the form
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment = trim($_POST['payment']);
    $order_details = trim($_POST['order_details']); // This comes from the hidden input

    // 2. Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, phone, address, payment_method, order_details) VALUES (?, ?, ?, ?, ?, ?)");
    
    // 3. Bind the variables ("ssssss" = six strings)
    $stmt->bind_param("ssssss", $name, $email, $phone, $address, $payment, $order_details);

    // 4. Execute the statement and check for success
    if ($stmt->execute()) {
        // Success! Redirect to the main shop page (index.html) with a success message.
        header("Location: index.html?status=order_success");
    } else {
        // Error! Redirect back to the checkout page with an error.
        header("Location: checkout.html?status=error");
    }

    // 5. Close the statement and connection
    $stmt->close();
    $conn->close();

} else {
    // If someone tries to access this file directly, redirect them.
    header("Location: index.html");
}
exit();
?>