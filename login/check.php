<?php
   include '../config.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get user input
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Establish a database connection
        $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare a SQL query using a prepared statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND pw = ?");
        $stmt->bind_param("ss", $username, $password);

        // Execute the query
        $stmt->execute();

        // Check if a matching user was found
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $user_data = $result->fetch_assoc();
            session_start();
		$_SESSION['username'] = $username;
            echo "Login Success! Redirecting to main page..";
        header("Location: ../");
        } else {
            // Authentication failed; you can display an error message
            echo "Login failed. Please check your credentials.";
        }
    }
?>
