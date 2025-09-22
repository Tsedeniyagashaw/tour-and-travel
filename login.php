<!DOCTYPE html>
<html>
<head>
    <title>Log In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body background="photo/2559618.jpg">
    <div class="container">
        <h2><center>Login In</center></h2> <br>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="btn-container">
                <button type="submit" name="submit">Submit</button>
                <a href="http://localhost/tour/signin.php">Sign Up</a>
            </div>
        </form>
    </div>

    <?php
    
    session_start();

    if (isset($_POST['submit'])) {
      
        $username = $_POST['username'];
        $password = $_POST['password'];

        
        $servername = "localhost";
        $db_username = "root";
        $db_password = "";
        $dbname = "tour";

        $conn = new mysqli($servername, $db_username, $db_password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }


    $stmt = $conn->prepare("SELECT * FROM customer WHERE customer_username=? AND customer_password=?");
    $stmt->bind_param("ss", $username, $password);

    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
  
        $_SESSION['username'] = $username;
        setcookie('username', $username, time() + (86400 * 30), "/"); 

        
        header("Location: book.php");
        exit();
    } else {
    
        echo "<script>alert('Invalid username or password.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>


</body>
</html>
