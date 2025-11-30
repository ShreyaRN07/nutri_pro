<?php
if (isset($_POST['registerbtn'])) {
    $email = test_input($_POST['email']);
    $password = test_input($_POST['password']);
    $phone = test_input($_POST['phone']);
    
    include 'connects.php';
    $mysqli = connectdb();

    // Check connection
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    // Hash the password before storing it in the database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL statement
    $sql = "INSERT INTO ureg (remail, rpass, rphone) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sss", $email, $hashed_password, $phone); // Bind parameters
    $stmt->execute();

    // Check if registration was successful
    if ($stmt->affected_rows > 0) {
        echo "Registration successful!";
    } else {
        echo "Registration failed.";
    }

    // Close the statement and connection
    $stmt->close();
    $mysqli->close();
}

// Function to sanitize input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
