<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['countryCode'] . $_POST['mobile'];
    $roomType = isset($_POST['roomType']) ? $_POST['roomType'] : [];

    // Validate and sanitize input
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $mobile = filter_var($mobile, FILTER_SANITIZE_STRING);

    // Perform more validation
    if (empty($name) || empty($email) || empty($mobile) || empty($roomType)) {
        // Handle empty fields
        echo "Please fill in all required fields.";
    } elseif (count($roomType) == 0) {
        // Handle no room type selected
        echo "Please select at least one room type.";
    } else {
        // Insert user data into the database
        $servername = "localhost";
        $dbusername = "root";
        $dbpassword = "root123";
        $dbname = "andheriboyspg";

        // Create connection
        $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and bind statement
        $stmt = $conn->prepare("INSERT INTO andheriboyspg (name, email, mobile, room_type) VALUES (?, ?, ?, ?)");
        
        // Convert roomType array to comma-separated string
        $roomTypeString = implode(", ", $roomType);

        $stmt->bind_param("ssss", $name, $email, $mobile, $roomTypeString);

        // Execute statement
        if ($stmt->execute() === TRUE) {
            echo "Submitted!";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>