<!DOCTYPE html>
<html>
<head>
  <title> Message Receiver Box</title>
 
  <style>
    *{
            margin: 0;
            padding: 0;
            border: none;
            outline: none;
            box-sizing: border-box;
            font-family: "poppins",sans-serif;

        }
        body{
                   display: flex;
                   height: 100%;
                   width: 100%;
                   margin: 0;
                
                 background: url(photo/stylish-glowing-digital-red-lines-banner_1017-23964.jpg);
               background-repeat: no-repeat;
               background-size: cover;
        }

    .message-box {
      width: 70%;
      height: 70%;
     
      margin: 2% 50px;
      padding: 10px;
      background: transparent;
      border: 2px solid #dddddd;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      overflow-y: auto;
      display: block;
      align-items: center;
      color: white;
    }

    .message-content {
      margin-top: 20px;
      margin-bottom: 10px;
     
      border: 2px solid #dddddd;
      background-color: whitesmoke ;
      border-radius: 15px;
      color: black;
    }

    .message-text {
      font-size: 14px;
      margin-bottom: 5px;
      margin-left: 5px;
    }

    .message-time {
      font-size: 12px;
      color: #888888;
    }

   
       
       
        .sidebar{
            position: sticky;
           top: 0;
           left: 0;
           bottom: 0;
           width: 115px;
           height: 100vh;
           padding: 0 1.7rem;
           color: aliceblue;
           overflow: hidden;
           transition: all 0.5s linear;
           background-color: darkslategrey;
        }
        .sidebar:hover{
            width: 240px;
            transition: 0.5s;
        }
        .logo{
            position: relative;
            height: 80px;
            padding: 16px;
            min-height: 100vh;
        }
        .menu{
            height: 88%;
            position: relative;
            list-style: none;
            padding: 0;
        }
        .menu li{
            padding: 1rem;
            margin: 8px 0;
            border-radius: 8px;
            transition: all 0.5s ease-in-out;
        }
        .menu li:hover{
            background-color: lightgray;
        }
        .menu a{
            color: white;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1.5 rem;
        }
        .menu a span{
            overflow: hidden;
        }
       
       
        .menu a i{
            font-size: 1.2rem;
        }
        .logout{
           
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
        }
        .whole{
                align-items: flex-start;    
                display: block;
                background: transparent;
                width: 100%;
               margin-top: 20px;
               background: url(photo/stylish-glowing-digital-red-lines-banner_1017-23964.jpg);
               background-repeat: no-repeat;
               background-size: cover;

            }
            .header-wrapper img{
                  width: 50px;
                  height: 50px;
                  cursor: pointer;
                  border-radius: 50%;
            }
         
            .header-wrapper{
              display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                background-color: white;
                border-radius: 10px;
                padding: 10px 2rem;
                margin-bottom: 1rem;
                margin-right: 0;
              
            }
            .header-title{
                color: blueviolet;

            }
            .user-info{
                display: flex;
                align-items: center;
                gap: 1rem;
            }
            .search-box{
                background-color: whitesmoke;
                border-radius: 15px;
                color: blueviolet;
                display: flex;
                align-items: center;
                gap: 5px;
                padding: 4px 12px;
            }
            .search-box input{
                background: transparent;
                padding: 10px;
            }
            .search-box i{
                font-size: 1.2rem;
                cursor: pointer;
                transition: all 0.5s ease-out ;
            }
            .search-box i:hover{
                transform: scale(1.2);
            }
    
           
        
         
        
    </style>
    
   </head>

    <div class="sidebar">
        <div class="logo">
            <ul class="menu">
                <li  class="active"> <a href="http://localhost/tour/admin.php"><img src="dashboard-3-512.png" alt="" width="15" length="20"><span>Dashaboard</span></a></li>
                <li > <a href="#"><img src="icon.png" alt="" width="20" length="20"> <span>Profile</span></a></li>
                <li > <a href="insertandremove.html"><img src="photo/plus_add_insert_append_icon_179162-1.png" alt="" width="20" length="20"> <span>add package</span></a></li>
                <li > <a href="insertandremove.html"><img src="photo/editdelete_104494.png" alt="" width="20" length="20"> <span>delete package</span></a></li>
                <li > <a href="#"><img src="2305px-Font_Awesome_5_regular_star_grey.svg.png" alt="" width="20" length="20"> <span>Testimonials</span></a></li>
                <li><a href="#"> <img src="icone-point-d-interrogation-question-gris.png" alt="" width="20" length="20"> <span>FAQ</span></a></li>
                <li><a href="http://localhost/tour/message.php"><img src="photo/grr.jpg" alt="" width="20" length="20"> <span>Messages</span></a></li>
                <li><a href="#"><img src="photo/notif.png" alt="" width="20" length="20"> <span>Notifications</span></a></li>
                <li><a href="#"><img src="grey-settings-icon-md.png" alt="" width="20" length="20"> <span>settings</span></a></li>
                <div class="logout"> <li  ><a href="#"><img src="logout-xxl.png" alt="" width="20" length="20"> <span>Log Out</span></a></li></div>
            </ul>
        </div>
    </div>
    <div class="whole">
    <div class="main-content">
        <div class="header-wrapper">
            <div class="header-title">
                <span>Primary</span>
                <h2>Dashboard</h2>
            </div>
             <div class="user-info">
                <div class="search-box">
                <img src="search-512.png" alt="" width="5" length="5">
                <input type="text" placeholder="Search"/>
             </div>
             <img src="icon.png" width="20" length="20"> 
            </div>
        </div>
      
         </div>
       
         




    
 
   <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "tour";
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Prepare and execute the SQL query to retrieve sent messages
    $sql = "SELECT * FROM review";
    $result = $conn->query($sql);
    
    // Display the sent messages
    if ($result->num_rows > 0) {
        echo '<div class="message-box">';
        echo  '<h2>Messages</h2>';
        while ($row = $result->fetch_assoc()) {
           

            echo ' <div class="message-content">';
            echo '<img src="icon.png"  width="20" height="20" alt="User Avatar">';
            echo '<span class="message-time">' . $row['name'] . '</span>';
           
            echo ' <p class="message-text">' . $row['comments'] . '</p>';
            echo '</div>';
            
           
        }
        echo '</div>'; 
        echo '</div>';
        
        }
     else {
        echo "<p>No messages found.</p>";
    }
    
    // Close the database connection
    $conn->close();
    ?>
   
 </div> 
  
</body>
</html>
