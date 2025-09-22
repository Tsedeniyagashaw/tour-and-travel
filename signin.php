<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body background="photo/2559618.jpg">
    <div class="container">
        <h2><center>Sign Up</center></h2> <br>
        <form action="signin.php" method="POST">
            <div class="form-group">
                <label for="fullname">Fullname:</label>
                <input type="text" id="fullname" name="customer_name" placeholder="Your Full Name" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="text" id="email" name="customer_email" placeholder="youremail@gmail.com" required>
            </div>
            <div class="form-group">
                <label for="email">User Name:</label>
                <input type="text" id="email" name="customer_username" placeholder="user name" required>
            </div>
            <div class="form-group">
                <label for="email">Phone Number:</label>
                <input type="text" id="email" name="customer_phone"  required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="customer_password" required>
            </div>
            <div class="form-group">
                <label for="cpassword">Confirm Password:</label>
                <input type="password" id="cpassword" name="cpassword" required>
            </div>
            <div class="btn-container">
                <button type="submit" name="submit">Submit</button>
                <a href="http://localhost/tour/login.php">Log In</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php

if (isset($_POST['submit'])) {

    $fullname = $_POST['customer_name'];
     $email = $_POST['customer_email'];
    $username=$_POST['customer_username'];
   $phone=$_POST['customer_phone'];
    $password = $_POST['customer_password'];
    $cpassword = $_POST['cpassword'];

   
   
 
}
?>
<?php

if (isset($_POST['submit'])) {

    $fullname = $_POST['customer_name'];
    $email = $_POST['customer_email'];
   $username=$_POST['customer_username'];
  $phone=$_POST['customer_phone'];
   $password = $_POST['customer_password'];
   $cpassword = $_POST['cpassword'];

 
    if (!preg_match("/^[A-Za-z\s]+$/", $fullname)) {
        echo "<script>alert('Invalid fullname!');</script>";
    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
        echo "<script>alert('Invalid email!');</script>";
    } elseif (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
        echo "<script>alert('Invalid username!');</script>";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Invalid phone number!');</script>";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        echo "<script>alert('password should be atlest 8 characters long!');</script>";
    } elseif ($password != $cpassword) {
        echo "<script>alert('Password do not match!');</script>";
    } else {

    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "tour";

    $conn = new mysqli($servername,  $dbusername,  $dbpassword, $dbname);
  
   
 
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    

      
        $stmt = $conn->prepare("INSERT INTO customer (customer_name, customer_email, customer_username, customer_phone, customer_password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $email, $username, $phone, $password);

       
        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $stmt->error;
        }
        echo "<script>alert('Registration successful!');</script>";

       
        $stmt->close();
        $conn->close();
    }
}
?>

