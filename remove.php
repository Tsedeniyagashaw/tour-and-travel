<?php
// Assuming you have a database connection established
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tour";

// Step 1: Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 2: Retrieve the package name from the form submission
    $packageName = $_POST['package_name'];

    // Step 3: Remove the package details from the database
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute a DELETE query
    $sql = "DELETE FROM tour WHERE tour_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $packageName);
    $stmt->execute();

    // Step 4: Delete the associated photo from the file system (assuming the photo's path is stored in the database)
    $sql = "SELECT tour_image FROM tour WHERE tour_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $packageName);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $photoPath = $row['tour_image'];

    // Delete the photo file
    if (file_exists($photoPath)) {
        unlink($photoPath);
    }

// Step 5: Display an alert message after deletion
echo "<script>alert('Package $packageName is removed successfully');</script>";

}

// Step 6: Display the form to the admin
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Tour Package</title>
</head>
<body>
    <h1>Delete Tour Package</h1>
    <form method="POST" action="">
        <label for="package_name">Package Name:</label>
        <input type="text" name="package_name" id="package_name" required>
        <button type="submit">Delete</button>
    </form>
</body>
</html>
