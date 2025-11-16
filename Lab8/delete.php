<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['Client_ID'];

    $stmt = $conn->prepare("DELETE FROM client_id WHERE Client_ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Record with ID $id deleted successfully!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('No record found with that ID.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Error deleting record: {$conn->error}'); window.location.href='index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
