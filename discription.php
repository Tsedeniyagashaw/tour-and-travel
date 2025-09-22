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
        <li><a class="active" href="http://localhost/tour/packagee.php">Package</a></li>
        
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



<?php

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "tour";


$dbcon = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

if (!$dbcon) {
    die("Database connection failed: " . mysqli_connect_error());
}


if (isset($_POST['tour_name']) && isset($_POST['tour_description']) && isset($_FILES['tour_image'])  && isset($_FILES['smallimg1']) && isset($_FILES['smallimg2'])) {

    $tourName = $_POST['tour_name'];
    $tourDescription = $_POST['tour_description'];
    $tourImage = $_FILES['tour_image']['name'];
    $smallImage1 = $_FILES['smallimg1']['name'];
    $smallImage2 = $_FILES['smallimg2']['name'];
    $smallImage3 = $_FILES['smallimg3']['name'];
    $smallImage4 = $_FILES['smallimg4']['name'];
    $tourDetails = $_POST['tour_details'];


    if ($_FILES['tour_image']['error'] === UPLOAD_ERR_OK &&
        $_FILES['smallimg1']['error'] === UPLOAD_ERR_OK &&
        $_FILES['smallimg2']['error'] === UPLOAD_ERR_OK &&
        $_FILES['smallimg3']['error'] === UPLOAD_ERR_OK &&
        $_FILES['smallimg4']['error'] === UPLOAD_ERR_OK) {

      
        $targetDirectory = "C:/xamp/htdocs/tour/photo/";
        $targetFilePath = $targetDirectory . $tourImage;
        if (move_uploaded_file($_FILES['tour_image']['tmp_name'], $targetFilePath)) {

          
            $smallDirectory = "C:/xamp/htdocs/tour/photo/"; 
            $smallFilePath1 = $smallDirectory . $smallImage1;
            $smallFilePath2 = $smallDirectory . $smallImage2;
            $smallFilePath3 = $smallDirectory . $smallImage3;
            $smallFilePath4 = $smallDirectory . $smallImage4;

            if (
                move_uploaded_file($_FILES['smallimg1']['tmp_name'], $smallFilePath1) &&
                move_uploaded_file($_FILES['smallimg2']['tmp_name'], $smallFilePath2) &&
                move_uploaded_file($_FILES['smallimg3']['tmp_name'], $smallFilePath3) &&
                move_uploaded_file($_FILES['smallimg4']['tmp_name'], $smallFilePath4)
            ) {
                
                $sql = "INSERT INTO tour (tour_name, tour_image, tour_description, smallimg1, smallimg2, smallimg3, smallimg4, tour_details) 
                        VALUES ('$tourName', '$tourImage', '$tourDescription', '$smallImage1', '$smallImage2', '$smallImage3', '$smallImage4', '$tourDetails')";

                if (mysqli_query($dbcon, $sql)) {
                    echo "<script>alert('Package $tourName is added successfully.');</script>";
                } else {
                    echo "Error: " . mysqli_error($dbcon);
                }
            } else {
                echo "Error uploading small images.";
            }
        } else {
            echo "Error uploading tour image.";
        }
    } else {
        echo "File upload error.";
    }
} 


$sql = "SELECT * FROM tour";
$result = mysqli_query($dbcon, $sql);


if (mysqli_num_rows($result) > 0) {
    $existingFiles = array();

    
    while ($row = mysqli_fetch_assoc($result)) {
        $tour = array(
            'tour_image' => 'photo/' . $row['tour_image'],
            'smallimg1' => 'photo/' . $row['smallimg1'],
            'smallimg2' => 'photo/' . $row['smallimg2'],
            'smallimg3' => 'photo/' . $row['smallimg3'],
            'smallimg4' => 'photo/' . $row['smallimg4'],
            'tour_name' => $row['tour_name'],
            'tour_description' => $row['tour_description'],
            'tour_details' => $row['tour_details']
        );

        $existingFiles[] = $tour;
    }
} else {
    $existingFiles = array();
}

mysqli_close($dbcon);
?>













  




<?php foreach ($existingFiles as $file) : ?>
<section id="partdetails" class="section-p1">
       
            <div class="single-part-image">
            <img src="<?php echo $file['tour_image']; ?>" alt="<?php echo $file['tour_name']; ?>" width="100%" >
          
            <div class="small-img-group">
           
                    <div class="small-img-col">
                        <img src="<?php echo $file['smallimg1']; ?>" width="130" height="130"  class="small-img" >
                    </div>
           
                    <div class="small-img-col">
                        <img src="<?php echo $file['smallimg2']; ?>" width="130" height="130"  class="small-img">
                    </div>
         
                    <div class="small-img-col">
                        <img src="<?php echo $file['smallimg3']; ?>" width="130" height="130"  class="small-img">
                    </div>
              
                    <div class="small-img-col">
                        <img src="<?php echo $file['smallimg4']; ?>" width="130" height="130"  class="small-img">
                    </div>
               
            </div>
            </div>
           
            <div class="single-part-details">
                <h6><?php echo $file['tour_name']; ?></h6>
                <h4><?php echo $file['tour_description']; ?></h4>
                <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
                <h4>Details</h4>
                <span><?php echo $file['tour_details']; ?></span>
            </div>
            </section>
            <?php endforeach; ?>
         
      
   
                






































<section id="partdetails" class="section-p1">
    <div class="single-part-image">
       <img src="photo/Bale Mountains National Park wtih lobelia.jpg" width="100%" id="mainImg" alt="">
       
       <div class="small-img-group">
       <div class="small-img-col">
        <img src="photo/Bale Mountains National Park wtih lobelia.jpg" width="130" height="130"  class="small-img" alt="">
    </div>
    <div class="small-img-col">
        <img src="photo/bale-mountains-national-park-grasslands-2.png" width="130" height="130" class="small-img" alt="">
    </div>
    <div class="small-img-col">
        <img src="photo/Bale-Mountains-1.jpg"  width="130" height="130" class="small-img" alt="">
    </div>
    <div class="small-img-col">
        <img src="photo/bale-mountain-lodge-traveller-3-17jul13-pr_b.jpg"  width="130" height="130" class="small-img" alt="">
    </div>
    </div>
</div>

<div class="single-part-details">
    <h6>Bale Mountains </h6>
    <h4>National Park</h4>
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span> Bale Mountains National Park is located in the southeastern part of Ethiopia and is known for its diverse wildlife and natural beauty. 
    The park encompasses a range of habitats, from Afro-alpine moorland to dense forests. 
    It is home to unique species like the Ethiopian mountain nyala and the endangered Ethiopian wolf.
    Bale Mountains National Park is a paradise for outdoor enthusiasts and wildlife lovers.
     The park encompasses diverse ecosystems, ranging from high-altitude moorlands to dense forests. 
     It is home to rare and endemic species, including the Ethiopian mountain nyala, Ethiopian wolf, and Bale monkey.
     Visitors can explore the park through guided hikes and spot an array of wildlife in their natural habitats.
</span>
</div>
</section>
<br>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/Lake_wenchi_crater.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/Lake_wenchi_crater.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Wonchi-worqambatour.com-wenchi-7.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Wonchi.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/fb.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Wonchi</h6>
    <h4>Lake in Ethiopia</h4>
   
    <select>
      <option>Select type</option>
      <option>Economy/Standard -> $500</option>
      <option>Premium/Luxury -> $700</option>
      <option>VIP/Exclusive -> $1000</option>
      <option>Group -> $600/ 1 person</option>
      <option>All-inclusive -> $800</option>
      <option>Customized/Private -> $750</option>
      
    </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span> Lake Wonchi is a crater lake located in the Ethiopian highlands, about 120 kilometers west of Addis Ababa. 
    It is known for its picturesque setting, surrounded by lush green hills and coffee plantations.
     Visitors can enjoy activities such as boating, hiking, and camping in the area.
     Lake Wonchi offers tranquility and natural beauty. The crystal-clear waters of the lake are perfect for boating and fishing.
      Surrounding the lake, you'll find lush green hills, waterfalls, and picturesque landscapes that make it an ideal spot for hiking and camping.
</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/debra-lebanos.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/debra-lebanos.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Debre-Libanos.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Debre-Libanos.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/1200px-Debre_Libanos_Monastery_Ethiopia_Oct19_D72_12186.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Deber Libanos</h6>
    <h4>Monastry in Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Debre Libanos is a monastery located in the Oromia Region, about 110 kilometers north of Addis Ababa. 
    It is an important religious site in Ethiopia and is known for its beautiful setting on the edge of a scenic gorge. 
    The monastery houses several churches and is a popular pilgrimage destination.
    Debre Libanos Monastery is known for its religious significance and its stunning location on the edge of a dramatic gorge carved by the Blue Nile River.
     The monastery houses ancient religious relics and offers a peaceful atmosphere for meditation and reflection. 
    The nearby Jemma River Gorge provides breathtaking views and opportunities for hiking and birdwatching.
</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/Fasil-Ghebbi.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/Fasil-Ghebbi.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/53787475a8f10046b25bf5f95ec5b3df.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/7bcd2d8a54a08e7f00bbef50497e3ecb.png"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/f5c384700a104138887ad9475ec46ebe.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Fasiledes Ghebbi</h6>
    <h4>Historical landmark in Gondar,Ethiopia</h4>
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span> Fasil Ghebbi is a fortress-city located in Gondar, Ethiopia. 
    It served as the residence of several Ethiopian emperors during the 17th and 18th centuries. 
    The complex includes palaces, churches, and other buildings built in a unique architectural style influenced by different cultures. 
    Fasil Ghebbi is now a UNESCO World Heritage site.
    Fasil Ghebbi, located in Gondar, showcases the grandeur and architectural brilliance of the Ethiopian empire during the reign of Emperor Fasilides and his successors.
     The royal enclosure consists of palaces, castles, and churches surrounded by high stone walls. 
    The buildings exhibit a unique blend of Ethiopian, Arabian, and European architectural styles.
</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/sof-omar-cave.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/sof-omar-cave.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/sofomar.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Sof_Omer_Cave,_Ethiopia_(21706598124).jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/sof-ormar-cave-1.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Sof Omar Cave(Hoqa Soof Umar)</h6>
    <h4>Tourist attraction in Ethiopia</h4>
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Sof Omar Cave is one of the largest and most spectacular cave systems in Africa, located in the Bale Zone of southeastern Ethiopia.
     The cave stretches for over 15 kilometers and contains an underground river. 
    It is a significant religious site for Muslims and an interesting destination for adventurous travelers.
    Sof Omar Cave is an awe-inspiring underground wonder.
     It features a vast network of chambers, galleries, and tunnels carved by the Web River.
      Visitors can explore the cave's natural formations, including stalactites and stalagmites, and witness the underground river flowing through the cave system.


</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/1_OShQzSdKvjMKrG_aVUOG3Q.jpeg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/1_OShQzSdKvjMKrG_aVUOG3Q.jpeg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Erta-Ale-volcano-Ethiopia.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/800px-Erta_Ale.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/160719115824-ethiopia4-erte-ale-volcano-danakil-desert-c-ethiopian-tourism-organization.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Erta-Ale volcano</h6>
    <h4>Shield volcano in Afar,Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Erta Ale is an active volcano located in the Danakil Depression in northeastern Ethiopia. 
    It is known for its persistent lava lake, making it one of the few volcanoes in the world with a continuously active lava lake.
     Erta Ale is a popular destination for adventure travelers and volcanologists, despite its remote and challenging location.
     Erta Ale is a mesmerizing natural wonder, featuring an active lava lake that continuously spews molten lava. 
     Trekking to the volcano's summit is a challenging but rewarding experience, allowing visitors to witness the raw power and beauty of an active volcano up close.
      The glowing lava lake against the night sky creates a surreal and unforgettable sight.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/f4ef6768115c9e926215eb4b875bc42f.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/f4ef6768115c9e926215eb4b875bc42f.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/1200px-Lalibela,_san_giorgio,_esterno_24.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/ethiopia-lalibela-mountains-sunrise-wsu3tv36llu2kj13.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/caption.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Lalibela</h6>
    <h4>Town in Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span> Lalibela is a town in northern Ethiopia known for its remarkable rock-hewn churches.
     These churches are carved out of solid rock and are considered to be one of the world's greatest architectural wonders.
     Lalibela is an important pilgrimage site for Ethiopian Orthodox Christians and attracts visitors from around the globe.
     Lalibela is not only famous for its rock-hewn churches but also for its religious and historical significance.
      The 11 monolithic churches in Lalibela are carved out of a single rock, and each has its unique architectural style and intricate carvings.
      These churches are still actively used for religious ceremonies and attract thousands of pilgrims during religious festivals.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/the-ancient-debre-damo-monastery-building-tigray-ethiopia.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/the-ancient-debre-damo-monastery-building-tigray-ethiopia.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Debre-Damo.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/I0000yKkkihhyCuo.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/depositphotos_188631174-stock-photo-gondar-ethiopia-january-interior-painted.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Debre-Damo Monastry</h6>
    <h4>Monastry in Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Debre Damo is a monastery located on a plateau in the northern Tigray region of Ethiopia. 
    It is one of the oldest monasteries in the country, dating back to the 6th century.
     Debre Damo is known for its unique access method - visitors must climb a vertical cliff using a leather rope to reach the monastery.
     Debre Damo Monastery is perched on top of a flat-topped mountain, providing breathtaking views of the surrounding landscape.
      The monastery is known for its ancient manuscripts, religious paintings, and rich cultural heritage.
      It is accessible only to men, as women are not allowed to climb the steep cliffs due to religious traditions.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/semen mountains.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/semen mountains.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/simien_mountains_scenery.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Simien Mountains NP 15 Worqamba Tour & Travel.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Simien-Mountains-Waterfall.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Semien Mountains National Park</h6>
    <h4>National Park in Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Semien Mountains National Park is a UNESCO World Heritage site located in the northern part of Ethiopia. 
    It is known for its dramatic landscapes, including jagged cliffs, deep valleys, and stunning viewpoints.
     The park is home to several endemic species, including the Ethiopian wolf and the walia ibex.
     Semien Mountains National Park is a rugged and breathtakingly beautiful destination, known as the "Roof of Africa." 
     It boasts dramatic landscapes, including jagged peaks, deep valleys, and precipitous cliffs. 
     The park is home to unique wildlife, such as the gelada baboon, Ethiopian wolf, and walia ibex, making it a paradise for nature lovers and hikers.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/Blue-Nile-Falls.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/Blue-Nile-Falls.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/blue-nile-falls-7.JPG" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/Blue_Nile_Falls-03,_by_CT_Snow.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/why_are_blue_nile_falls_near_bahir_dar_our_top_destination.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Blue Nile River</h6>
    <h4>River in Afirca</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>The Nile River is one of the world's longest rivers and is of great historical and cultural significance in Ethiopia.
     It originates from Lake Tana and flows through the country, providing water and sustenance to communities along its banks. 
    The Blue Nile, one of the Nile's main tributaries, starts in Ethiopia and merges with the White Nile in Sudan.
    : The Nile River is not only a lifeline for Ethiopia but also one of the world's most iconic rivers.
     It has played a significant role in the country's history and culture, supporting agriculture, transportation, and providing a source of water.
     The Nile's scenic beauty and its importance in Ethiopian life make it a popular destination for river cruises and boat tours.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/obelisk-kingdom-Aksum-Ethiopian-name-city.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/obelisk-kingdom-Aksum-Ethiopian-name-city.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/360_F_554733188_uHZ4HvipmNllQfZ5uMyRS7MDXRSVxDrQ.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/1200px-Rome_Stele.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/king-ezanas-stela.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>obelisk of Aksum</h6>
    <h4>Historical Landmark in Tigray,Ethiopia</h4>
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
    <input type="number" value="1">
    <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Aksum, also known as Axum, is an ancient city in northern Ethiopia.
     It was once the capital of the Aksumite Empire, a powerful civilization that dominated the region from the 1st to the 8th century AD. 
    Aksum is renowned for its towering obelisks, impressive ruins, and archaeological sites that reflect its rich history and cultural heritage.
    Aksum is an archaeological treasure trove that offers a glimpse into the ancient civilization that once flourished there. 
    The city was a major trading hub and is reputed to be the resting place of the Ark of the Covenant.
     Visitors can explore ancient tombs, towering obelisks, the ruins of royal palaces, and the Stelae Field, which features massive carved stone pillars.

</span>
</div>
</section>
<section id="partdetails" class="section-p1">
    <div class="single-part-image">
        <img src="photo/lake tana worqamba9.jpg" width="100%" class="mainImg" alt="">
        
        <div class="small-img-group">
        <div class="small-img-col">
         <img src="photo/lake tana worqamba9.jpg" width="130" height="130"  class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/lake-tana.jpg" width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/papyrus-boats-lake-tana-ethiopia.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     <div class="small-img-col">
         <img src="photo/image003.jpg"  width="130" height="130" class="small-img" alt="">
     </div>
     </div>
    </div>
<div class="single-part-details">
    <h6>Lake Tana</h6>
    <h4>Lake in Ethiopia</h4>
   
    <select>
        <option>Select type</option>
        <option>Economy/Standard -> $500</option>
        <option>Premium/Luxury -> $700</option>
        <option>VIP/Exclusive -> $1000</option>
        <option>Group -> $600/ 1 person</option>
        <option>All-inclusive -> $800</option>
        <option>Customized/Private -> $750</option>
        
      </select>
    Number of people 
  <input type="number" value="1">
  <button class="normal"><a href="http://localhost/tour/login.php"class="colo">Book now</a></button>
    <h4>Details</h4>
<span>Lake Tana is the largest lake in Ethiopia and is situated in the northern part of the country.
     It is renowned for its scenic beauty and is an important water source for the Blue Nile River. 
     The lake is dotted with numerous islands, some of which host ancient monasteries dating back to the 14th century.
     These monasteries contain religious artifacts and beautiful frescoes.
     Lake Tana is not only a scenic marvel but also an important cultural and ecological site.
      It is home to numerous monasteries, some of which still serve as centers of religious learning and house valuable religious artifacts. 
     The lake is also a sanctuary for various bird species and supports a diverse ecosystem.


</span>
</div>
</section>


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
    <script>
        var mainImg = document.getElementById("mainImg");
        var smallimg= document.getElementsByClassName("small-img");
    
        smallimg[0].onclick = function(){
           mainImg.src = smallimg[0].src; 
        }
        smallimg[1].onclick = function(){
           mainImg.src = smallimg[1].src; 
        }
        smallimg[2].onclick = function(){
           mainImg.src = smallimg[2].src; 
        }
        smallimg[3].onclick = function(){
           mainImg.src = smallimg[3].src; 
        }
      
    </script>
    <script src="script.js"></script>
    
</body>
</html>

