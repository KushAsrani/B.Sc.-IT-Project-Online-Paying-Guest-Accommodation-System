<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];

    // Validate and sanitize input
    $username = filter_var($username, FILTER_SANITIZE_STRING);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $phone = filter_var($phone, FILTER_SANITIZE_STRING);

    // Perform more validation
    if (empty($username) || empty($email) || empty($password) || empty($phone) || empty($gender)) {
        // Handle empty fields
        echo "Please fill in all required fields.";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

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

        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Username or email already exists
            echo "Username or email already registered.";
        } else {
            // Insert user data into the database
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, phone, gender) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $email, $hashed_password, $phone, $gender);

            if ($stmt->execute() === TRUE) {
                echo "<script> alert('Registration successful!'); window.location='Main.html'; </script>";
            } else {
                echo "Error: " . $stmt->error;
            }
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>
