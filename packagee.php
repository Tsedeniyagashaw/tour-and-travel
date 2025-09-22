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
</section>
<section id="page-header">
    
    <h2>#OurPackages</h2>
    
    <p>Book your adventure: Secure your Spot Now!</p>
    
</section>

    <?php

require_once 'connector.php';


$databaseName = "tour"; 
if (!mysqli_select_db($dbcon, $databaseName)) {
    die("Failed to select database: " . mysqli_error($dbcon));
}


$sql = "SELECT * FROM tour";
$result = mysqli_query($dbcon, $sql);

if (mysqli_num_rows($result) > 0) {

    $existingFiles = [ ];
}
   
    while ($row = mysqli_fetch_assoc($result)) {
        $tourName = $row['tour_name'];
   
        $tourDescription = $row['tour_description'];
        $tourImage=$row['tour_image'];

        $tour = array(
            'tour_name' => $tourName,
            'tour_description' => $tourDescription,
            'tour_image' => $tourImage
        );
        $existingFiles[] = $tour;
    }
    ?>
    <?php if(isset( $existingFiles)){?>
           <section id="page1" class="section-p1">
            
           <h2>#NewPackages</h2> <br>
<div class="part-container">

    <?php foreach ($existingFiles as $file):?>

        <div class="part" onclick="window.location.href='discription.html';">
        <?php
        $imagePath = 'photo/' . $file['tour_image']; 
        if (file_exists($imagePath)): ?>
            <img src="<?php echo $imagePath; ?>" alt="<?php echo $file['tour_name']; ?>">
        <?php else: ?>
            <img src="<?php echo $file['tour_image']; ?>">
        <?php endif; ?>
        <h5><?php echo  $file['tour_name']; ?></h5><hr>
        <span><?php echo $file['tour_description']; ?>
        </span>
        </div> 
     
    <?php endforeach; ?> 
    <?php } ?>
    
        </div>
     
   
  
    
</section> 


<?php    


mysqli_close($dbcon);
?>






<section id="page1" class="section-p1">
     
<h2>#Packages</h2> <br>

<div class="part-container">
   
    
    <div class="part" onclick="window.location.href='wonchi.html';">
        <img src="photo/Lake_wenchi_crater.jpg"  alt="">
        <div class="des">
              <h5>Wonchi</h5> <hr>
              <span>Lake in Ethiopia</span>
          
           
        </div>
    </div>
    <div class="part" onclick="window.location.href='lib.html';">
        <img src="photo/debra-lebanos.jpg"  alt="">
        <div class="des">
              <h5>Deber Libanos</h5> <hr>
              <span>Monastry in Ethiopia</span>
          
           
        </div>
    </div>
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/Fasil-Ghebbi.jpg"  alt="">
        <div class="des">
              <h5>Fasiledes Ghebbi</h5> <hr>
              <span>Historical landmark in Gondar,Ethiopia</span>
          
           
        </div>
    </div>
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/1_OShQzSdKvjMKrG_aVUOG3Q.jpeg"  alt="">
        <div class="des">
              <h5>Erta-Ale volcano</h5> <hr>
              <span>Shield volcano in Afar,Ethiopia</span>
          
           
        </div>
    </div>
   
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/f4ef6768115c9e926215eb4b875bc42f.jpg"  alt="">
        <div class="des">
            <h5>Lalibela</h5><hr>
              
            <span>Town in Ethiopia</span>
          
           
        </div>
    </div>
  


    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/the-ancient-debre-damo-monastery-building-tigray-ethiopia.jpg"  alt="">
        <div class="des">
            <h5>Debre-Damo Monastry</h5><hr>
              
            <span>Monastry in Ethiopia</span>
          
           
        </div>
    </div>
    
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/Blue-Nile-Falls.jpg"  alt="">
        <div class="des">
              <h5>Blue Nile River</h5> <hr>
              <span>River in Afirca</span>
          
           
        </div>
    </div>
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/obelisk-kingdom-Aksum-Ethiopian-name-city.jpg"  alt="">
        <div class="des">
              <h5>obelisk of Aksum</h5> <hr>
              <span>Historical Landmark in Tigray,Ethiopia</span>
          
           
        </div>
    </div>
    <div class="part" onclick="window.location.href='discription.html';">
        <img src="photo/lake tana worqamba9.jpg"  alt="">
        <div class="des">
              <h5>Lake Tana</h5> <hr>
              <span>Lake in Ethiopia</span>
          
           
        </div>
    </div>
    
   
      
    
    </div>
   

        </section>








<section id="pagination" class="section-p1">
    <a href="packagee.php">1</a>
    <a href="pack2.php">2</a>
    <a href="pack3.php">3</a>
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
        <a href="book.html">Booking Information</a>
        <a href="#">privacy policy</a>
        <a href="#">Terms and Conditions</a>
        <a href="contact.html">Contact Us</a>
    </div>
    <div class="col">
        <h4>My Account</h4>
        <a href="login.html">Sign In</a>
        <a href="#">Reservation status</a>
        <a href="contact.html">Help</a>
    </div>
    <div class="col install" >
        
      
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