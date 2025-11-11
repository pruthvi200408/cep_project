<?php
/*
 * DATABASE CONFIGURATION
 * This file connects your PHP scripts to your MySQL database.
 */

// --- Database Credentials ---
// !! Change these to match your local or live server environment.
$servername = "localhost";   // Usually "localhost"
$username = "root";          // Default for XAMPP/MAMP is "root"
$password = "";              // Default for XAMPP/MAMP is empty ""
$dbname = "project";         // The database name you just created

// --- Create Connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Check Connection ---
if ($conn->connect_error) {
    // Stop the script and show a generic error message
    // In a real production app, you would log this error, not show details.
    die("Connection failed. Please try again later.");
}

// Set character set to utf8mb4 for full emoji/language support
$conn->set_charset("utf8mb4");

?>