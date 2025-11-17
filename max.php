<?php

// 1. Database Connection Configuration
$servername = "localhost";
$username = "root"; 
$password = "";     
// Apne database ka naam yahan likhein (Example: edudata)
$dbname = "max"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}

// Check agar form submit hua hai
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    ## A. DATA KO SCREEN PAR DIKHANA (Debugging)
    echo "<h1>Data Received from Flowmax Form: (Debugging Output)</h1>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    echo "<hr>";


    ## B. DATA KO SANITIZE KARNA AUR COLLECT KARNA
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $model = $conn->real_escape_string($_POST['model']);
    $motor_type = $conn->real_escape_string($_POST['motor-type']);
    
    // Model value ko user-friendly naam mein badalna
    $model_display = [
        'standard' => 'Flowmax Standard',
        'pro' => 'Flowmax Pro'
    ];
    $model_name = isset($model_display[$model]) ? $model_display[$model] : $model;


    ## C. SQL Query for Insertion
    $sql = "INSERT INTO max (full_name, phone_number, address, model_selected, motor_horsepower)
            VALUES ('$name', '$phone', '$address', '$model_name', '$motor_type')";

    ## D. Execute and Check Query
    if ($conn->query($sql) === TRUE) {
        // Success message
        echo "✅ **Success!** Aapka Flowmax order record ho gaya hai.<br>Model: **$model_name** | Phone: **$phone**";
        echo "<br>We will contact you within 24 hours. (Check phpMyAdmin for record)";

    } else {
        // Error message
        echo "❌ **Database Insertion Error:** Data save nahi hua. Please check your **flowmax_orders** table structure. Error: " . $conn->error;
    }

} else {
    echo "This page is meant to process form submissions.";
}

## 3. Close Connection
$conn->close();
?>