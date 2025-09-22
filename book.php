<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour and Travel</title>
    <link rel="stylesheet" href="style.css">
 
</head>
<body>
    <section id="header" >
        <a href="#"><img src="photo/logo.jpg" width="100" height="100" class="logo" alt=""></a>
    <div>
        <ul id="navbar">
            <li><a   href="index.html">Home</a></li>
            <li><a class="active" href="http://localhost/tour/packagee.php">package</a></li>
            <li><a href="about.html">about</a></li>
            <li><a href="http://localhost/tour/contact.php">contact</a></li>
            <li><a   href="http://localhost/tour/login.php">login</a></li>
          
    
            <a href="#" id="close"><img src="logo/482185-200.png" width="25" height="25"></a>
        </ul>
    </div>
    <div id="mobile">
        <img  id="bar" class="fas fa-outdent" src="logo/588a64e7d06f6719692a2d11.png" width="25" height="25" alt=""> 
    </div>
    </section>




    <div class="container">
        <form action="book.php" method="POST">
          <h1>Booking Form</h1>
          <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="customer_name" placeholder="Enter your name" required>
          </div>
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="customer_email" placeholder="Enter your email" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone:</label><br>
            <input type="tel" id="phone" name="customer_phone" placeholder="Enter your phone number" required>
          </div>
          <div class="form-group">
            <label for="username">username:</label><br>
            <input type="tel" id="username" name="customer_username" placeholder="Enter your username" required>
          </div>
          <div class="form-group">
            <label for="Password">Password:</label><br>
            <input type="text" id="Password" name="customer_password" placeholder="Enter your password" required>
          </div>
          <div class="form-group">
        <?php  $database_host = "localhost";
$database_name = "tour";
$database_user = "root";
$database_password = "";

$connection = mysqli_connect($database_host, $database_user, $database_password, $database_name);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}


$query = "SELECT tour_name FROM tour";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($connection));
}

$tour_names = array();

while ($row = mysqli_fetch_assoc($result)) {
    $tour_names[] = $row['tour_name'];
}

mysqli_free_result($result);
mysqli_close($connection);
?>

<label for="tour_place">Select Tour Place:</label>
    <select name="tour_name" width= "1000" id="tour_place">
        <?php foreach ($tour_names as $place): ?>
            <option value="<?php echo $place; ?>"><?php echo $place; ?></option>
        <?php endforeach; ?>
    </select>
    <div class="btn-container">
            <button type="submit" name="click" value="Submit">Submit</button>
          </div>
        </form>
      </div>
</form>
</div>
<?php


if(isset($_POST['click'])){
 
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];
    $phone = $_POST['customer_phone'];
    $username = $_POST['customer_username'];
    $password = $_POST['customer_password'];

    $departureDate = date('Y-m-d', mt_rand(strtotime('2023-01-01'), strtotime('2023-12-25')));
    $departureTime = date('H:i:s', mt_rand(0, 86399));
    $arrivalDate = date('Y-m-d', mt_rand(strtotime('2023-01-26'), strtotime('2023-12-31')));
    $arrivalTime = date('H:i:s', mt_rand(0, 86399));

    
    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "tour";

    $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

   
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }


    $customerSql = "INSERT INTO customer (customer_name, customer_email, customer_phone, customer_username, customer_password) VALUES (?, ?, ?, ?, ?)";
    $bookingSql = "INSERT INTO booking (customer_id, arrival_date, arrival_time, departure_date, departure_time) SELECT customer_id, ?, ?, ?, ? FROM customer WHERE customer_name = ?";


    $customerStmt = $conn->prepare($customerSql);
    $bookingStmt = $conn->prepare($bookingSql);

    $customerStmt->bind_param("sssss", $name, $email, $phone, $username, $password);

    $bookingStmt->bind_param("sssss", $arrivalDate, $arrivalTime, $departureDate, $departureTime, $name);

    
    if ($customerStmt->execute()) {
        
        $customerId = $conn->insert_id;

        
        $bookingStmt->bind_param("i", $customerId);

      
        if ($bookingStmt->execute()) {
            echo "<script>alert('Submitted successfully');</script>";
        } else {
            echo "Error: " . $bookingStmt->error;
        }
    } else {
        echo "Error: " . $customerStmt->error;
    }

    $bookingStmt->close();
    $customerStmt->close();
    $conn->close();
}
?>

   
      
  <?php 
    
    
      if(isset($_POST['click'])){
$bookingInfo = array(
    'customer_name' => $name,
    'customer_email' => $email,
    'customer_phone' => $phone,
    'tour_name' => $_POST['tour_name']
);


setcookie('booking_info', serialize($bookingInfo), time() + (86400 * 30), "/");


if (isset($_COOKIE['booking_info'])) {
  
    $bookingInfo = unserialize($_COOKIE['booking_info']);

  
    $name = $bookingInfo['name'];
    $email = $bookingInfo['email'];
    $phone = $bookingInfo['phone'];
    $tourName = $bookingInfo['tour_name'];

   
}
if (isset($_COOKIE['booking_info'])) {
   
    $bookingInfo = unserialize($_COOKIE['booking_info']);

   
    $name = $bookingInfo['name'];
    $email = $bookingInfo['email'];
    $phone = $bookingInfo['phone'];
    $tourName = $bookingInfo['tour_name'];

   
}

if (isset($_COOKIE['booking_info'])) {
    
    $bookingInfo = unserialize($_COOKIE['booking_info']);

  
    $name = $bookingInfo['name'];
    $email = $bookingInfo['email'];
    $phone = $bookingInfo['phone'];
    $tourName = $bookingInfo['tour_name'];

} 
      }

?>



    
<button onclick="topFunction()" id="myBtno" title="Go to top">Top</button> 
<footer  class="section-p1">
    <div class="col">
        <img class="logo" src="photo/logo.jpg" width="50" height="50" alt="">
        <h4>contact</h4>
        <p> <strong>Address:</strong> addis ababa bole</p>
        <p> <strong>Phone:</strong> 0904082173</p>
        <p> <strong>Hour:</strong>10:00-18:00,Mon-Sat</p>
        <div class="follow">
            <h4>Follow Us</h4>
            <div class="icon">
                <a href="https://www.facebook.com"> <img src="logo/vinnytsia-ukraine-april-27-2023-popular-social-media-icon-facebook_545793-1680.jpg" width="20" height="20" alt=""> </a>
                <a href="https://www.twitter.com"> <img src="logo/pngtree-twitter-social-media-round-icon-png-image_6315985.png" width="20" height="20" alt=""></a>
                <a href="https://www.instagram.com"> <img src="logo/pngtree-instagram-icon-png-image_6315974.png" width="20" height="20" alt=""></a>
                 <a href="https://www.pinterest.com"> <img src="logo/2048px-Pinterest_Shiny_Icon.svg.png" width="20" height="20" alt=""></a>
                 <a href="https://www.youtube.com"> <img src="logo/1384060.png" width="20" height="20" alt=""></a>
             </div>
        </div>
    </div>
</div>
<div class="col">
    <h4>About</h4>
    <a href="about.html">About Us</a>
    <a href="#">Booking Information</a>
    <a href="#">privacy policy</a>
    <a href="#">Terms and Conditions</a>
    <a href="http://localhost/tour/contact.php">Contact Us</a>
</div>
<div class="col">
    <h4>My Account</h4>
    <a href="http://localhost/tour/login.php">Sign In</a>
    
    <a href="#">Reservation status</a>
    <a href="http://localhost/tour/contact.php">Help</a>
</div>
<div class="col install" >
    <h4>Install App</h4>
    <p>From App Store or Google Play</p>
    <div class="row">
      <img src="logo/222-2228956_app-store-logo-app-store-icon-white.png"width="100" height="25" alt="">
      <img src="logo/2560px-Google_Play_logo_(2012-2015).svg.png" width="100" height="25" alt="">
    </div>
    <p>Secured Payment Getways</p>
    <img src="logo/card-icons.png"  width="200" height="50" alt="">
</div>
<div class="copyright">
    <p> 2023,  Tour and Travel Website</p>
</div>
</footer>
<script src="script.js"></script>
</body>
</html>