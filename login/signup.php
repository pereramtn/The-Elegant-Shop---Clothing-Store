<?php
error_reporting(E_ALL);
ini_set('display_errors', 'On');
    include '../config.php';

    $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

    // Check for a successful connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (firstname, lastname, address, email, gender, username, pw) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $firstname, $lastname, $address, $email, $gender, $username, $password);

    if ($stmt->execute()) {
        echo "ok";
	header("Location: ../Login.html");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
?>
