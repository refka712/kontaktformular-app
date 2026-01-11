<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $sql = "INSERT INTO users (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "Vielen Dank für Ihre Nachricht!";
    } else {
        echo "Fehler: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
