
<?php

$namePattern = "/^[a-zA-Z\s]+$/";
$emailPattern = "/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";


$nameError = $emailError = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if(!preg_match($namePattern, $name)) {
    
        echo "<script>alert('Please enter a valid name');</script>";
     

      
    }

  
    if (!preg_match($emailPattern, $email)) {
      
        echo "<script>alert('Please enter a valid email address');</script>";
       
    }



    if (empty($nameError) && empty($emailError)) {
        
        echo "<script>alert('Message sent successfully');</script>";
           
       
    }
}


if(isset($_POST['name'])&&isset($_POST['email'])&&isset($_POST['message'])){
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tour";
$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



    $stmt = $conn->prepare("INSERT INTO review (name, email, comments) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

  
    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

  
    $stmt->close();
    $conn->close();
}
?>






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
            <li><a href="http://localhost/tour/package.php">package</a></li>
            <li><a href="about.html">about</a></li>
            <li><a  class="active" href="http://localhost/tour/contact.php">contact</a></li>
            <li><a   href="http://localhost/tour/login.php">login</a></li>
          
    
            <a href="#" id="close"><img src="logo/482185-200.png" width="25" height="25"></a>
        </ul>
    </div>
    <div id="mobile">
        <img  id="bar" class="fas fa-outdent" src="logo/588a64e7d06f6719692a2d11.png" width="25" height="25" alt=""> 
    </div>
    </section>
<section id="page-header" class="about-header">
    
    <h2>#Let's_talk</h2>
    
    <p>LEAVE A MESSAGE, We love to hear from you!</p>
    
</section>




<section id="form-details">
<form action="contact.php" method="post">
    <span>LEAVE A MESSAGE</span>
    <h2>We love to hear form you</h2>
 
<form method="post" action="contact.php">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" required>

    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>

    <label for="message">Message:</label>
    <textarea name="message" id="message" cols="50" row="50"></textarea>

    <button type="submit">Submit</button>
</form>
</form>




</section>
<section id="contact-details" class="section-p1">
    <div class="details">
        <span>GET IN TOUCH</span>
        <h2>Visit our one of agency location or contact us today</h2>
    <h3>Head office</h3>
    <div>
       <li> <img src="photo/pngtree-signboard-icon-empty-street-icon-vector-png-image_46194064.jpg" alt="" width="40" height="25">
    <p>bole street wello sefer 1000</p></li> 
    <li> <img src="photo/message-16.png" alt="" width="40" height="25">
        <p>tourandtravel@gmail.com</p></li> 
        <li> <img src="photo/Call-icon-on-transparent-background-PNG.png" alt="" width="40" height="25">
            <p>+251904082173</p></li> 
            <li> <img src="photo/clock-icon-transparent-free-icon-free-png.png" alt="" width="40" height="25">
                <p>Monday to Saturday: 8:00am to 16pm</p></li> 
</div>
</div>
<div class="map">
    <a href="googlemaps.com"> <iframe src="map.html" frameborder="0" width="600" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe> </a>
    </div>
</section>

<button onclick="topFunction()" id="myBtno" title="Go to top"><img src="photo/icons8-chevron-40.png" alt=""></button> 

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
    <a href="http://localhost/tour/book.php">Booking Information</a>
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
   
    <p>Secured Payment Getways</p>
    <img src="logo/card-icons.png"  width="200" height="50" alt="">
</div>
<div class="copyright">
    <p> 2023,  Tour and Travel Website</p>
</div>
</footer>
<script >
    function mydisplay(){
      alert("THANK YOU FOR VISITING THIS WEBSITE");
    }
    </script>
    <script src="script.js"></script>
</body>
</html>