<?php
require 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $Address = $_POST['Address'];
    $city = $_POST['City'];
    $Province = $_POST['Province'];
    $PinCode = $_POST['PinCode'];

    $stmt = $conn->prepare("INSERT INTO client_id (email, Address, City, Province, PinCode) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $email, $Address, $city, $Province, $PinCode);

    if ($stmt->execute()) {
        echo "<script>alert('Record added successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error adding record: {$conn->error}'); window.location.href='index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
