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
$tour_packages= [
    ['name'=>'Wonchi','description'=>'Lake in Ethiopia','image'=>'photo/Lake_wenchi_crater.jpg'],
    ['name'=>'Deber Libanos','description'=>'Monastry in Ethiopia','image'=>'photo/debra-lebanos.jpg'],
    ['name'=>'Fasiledes Ghebbi','description'=>'Historical landmark in Gondar,Ethiopia','image'=>'photo/Fasil-Ghebbi.jpg'],
    ['name'=>'Erta-Ale volcano','description'=>'Shield volcano in Afar,Ethiopia','image'=>'photo/1_OShQzSdKvjMKrG_aVUOG3Q.jpeg'],
    ['name'=>'Lalibela','description'=>'Town in Ethiopia','image'=>'photo/f4ef6768115c9e926215eb4b875bc42f.jpg'],
    ['name'=>'Debre-Damo Monastry','description'=>'Monastry in Ethiopia','image'=>'photo/the-ancient-debre-damo-monastery-building-tigray-ethiopia.jpg'],
    ['name'=>'Blue Nile River','description'=>'River in Africa','image'=>'photo/Blue-Nile-Falls.jpg'],
    ['name'=>'obelisk of Aksum','description'=>'Historical Landmark in Tigray,Ethiopia','image'=>'photo/obelisk-kingdom-Aksum-Ethiopian-name-city.jpg'],
    ['name'=>'Lake Tana','description'=>'Lake in Ethiopia','image'=>'photo/lake tana worqamba9.jpg']

]

?>
<section id="page1" class="section-p1">

<div class="part-container">
    
       <?php foreach ($tour_packages as $package): ?>
        <div class="part" onclick="window.location.href='discription.html';">
            <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['name']; ?>"> 
            <h5> <?php echo $package['name']; ?></h5> <hr>
            <span><?php echo $package['description']; ?>
            </span>
         
      
  

    </div> 
    <?php endforeach; ?> 
        </div>
       
    </div>
   
   
    
      
    
    </div>
    </section>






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