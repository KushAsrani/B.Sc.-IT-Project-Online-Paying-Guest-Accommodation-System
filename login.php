<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate and sanitize input
    $username = filter_var($username, FILTER_SANITIZE_STRING);
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    // Perform more validation
    if (empty($username) || empty($password)) {
        // Handle empty fields
        echo "Please fill in both username and password.";
    } else {
        // Connect to the database
        $servername = "localhost";
        $dbusername = "root";
        $dbpassword = "root123";
        $dbname = "users";

        // Create connection
        $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and bind statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);

        // Execute statement
        $stmt->execute();

        // Get result
        $result = $stmt->get_result();

        // Check if a user with the entered username exists
        if ($result->num_rows == 1) {
            // Fetch user data
            $row = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $row['password'])) {
                // Password is correct, login successful
                $_SESSION['username'] = $username; // Store username in session
                
                // Close statement and connection
                $stmt->close();
                $conn->close();

                echo "<script>alert('Login successful!');</script>";

                echo "<script>window.location.href = 'Main.php';</script>";
                exit(); // Make sure to exit after redirection
            } else {
                // Password is incorrect
                echo "Invalid username or password.";
            }
        } else {
            // No user found with the entered username
            echo "Invalid username or password.";
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>
