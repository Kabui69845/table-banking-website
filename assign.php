<?php
$conn = new mysqli("localhost", "root", "", "assign");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $name = $_POST['username'];
    $phone = $_POST['phone'];
    $comments = $_POST['comments'];

    $sql = "INSERT INTO contact (name, phone, comments)
            VALUES ('$name', '$phone', '$comments')";

    if ($conn->query($sql) === TRUE) {
        echo "Thank you! Your message has been sent.";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
