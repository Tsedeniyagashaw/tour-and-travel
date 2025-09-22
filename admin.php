<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="style.css">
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
        .main-content{
                 position: relative;    
                display: block;
                background: transparent;
                width: 100%;
                height: 70%;
                padding: 1rem;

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
          
            .card-container{
                background-color: white;
                padding: 2rem;
                border-radius: 10px;
            }
            .card-wrapper{
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
            }
         
           
           .main-title{
            color: lightslategray;
            padding-bottom: 10px;
            font-size: 15px;

        
           }
           .payment-card{
            background-color: lightcyan;
            border-radius: 10px;
            padding: 1.2rem;
            width: 290px;
            height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.5s ease-in-out;
           } 
           .payment-card:hover{
            transform: translateY(-5px);
           }
           .card-header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
           }
           .amount{
            display: flex;
            flex-direction: column;

           }
           .title{
            font-size: 12px;
            font-weight: 200;
           }
           

           .table{
            background-color: lightgrey;
            margin-top: 1rem;
            border-radius: 10px;
            padding: 2rem;
           }
           .table-container{
            width: 100%;
            overflow-x: auto;
           }
           table{
            width: 100%;
            border-collapse: collapse;
           }
           thead{
            background-color: lightslategray;
           }
           th,td{
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
           }
           th{
            background-color: #333;
            font-weight: bold;
           }
           tbody{
            background-color: white;
           }
           tbody  tr:nth-child(even){
            background-color: #f2f2f2;
           }
           td{
            padding: 15px;
            font-size: 14px;
            color: #333;
           }
           tr:nth-child(even){
            background-color: white;
           }
           tfoot{
            background-color: lightslategray;
            font-weight: bold;
            color: white;
           }
           tfoot td{
            padding: 15px;
           }
           .table-container button{
            color: #333;
            background: none;
            cursor: pointer;
           }
    </style>
</head>
<body>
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
       
   
 
 
   
    <?php
// Database connection details
$database_host = "localhost";
$database_name = "tour";
$database_user = "root";
$database_password = "";

// Create a connection
$connection = mysqli_connect($database_host, $database_user, $database_password, $database_name);

// Check the connection
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

$query = "SELECT c.customer_id,c.customer_name,c.customer_email,c.customer_phone,c.customer_username,b.arrival_time,b.arrival_date,b.depature_time,b.depature_date
from customer as c
INNER JOIN booking as b ON
c.customer_id = b.customer_id;";
$result = mysqli_query($connection, $query);

// Check if the query was successful
if ($result) {
    ?>
    <div class="table">
        <h3 class="main-title">Booked</h3>
        <div class="table-container">
        <table>
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Customer Name</th>
                            <th>Customer Email</th>
                            <th>Customer Phone</th>
                            <th>Customer Username</th>
                            <th>Arrival Time</th>
                            <th>Arrival Date</th>
                            <th>Departure Time</th>
                            <th>Departure Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
              
                        <tr>
                            <td><?php echo $row['customer_id']; ?></td>
                            <td><?php echo $row['customer_name']; ?></td>
                            <td><?php echo $row['customer_email']; ?></td>
                            <td><?php echo $row['customer_phone']; ?></td>
                            <td><?php echo $row['customer_username']; ?></td>
                            <td><?php echo $row['arrival_time']; ?></td>
                            <td><?php echo $row['arrival_date']; ?></td>
                            <td><?php echo $row['depature_time']; ?></td>
                            <td><?php echo $row['depature_date']; ?></td>
                           
                            <td>  <div class="approve-btn"><button id="approve-btn" >Approve</button></div>
                            <div  class="reject-btn"> <button  id="reject-btn">Reject</button> </div></td> 
                        </tr>
                    </tbody>
               
                <?php
            }
            
            ?>
            </table>
        </div>
    </div>
    <?php
} else {
    echo "Failed to retrieve data: " . mysqli_error($connection);
}



?>
<section id="pagination" class="section-p1">
    <a href="insertandremove.html"><</a>
    <a href="http://localhost/tour/admin.php">.</a>
    <a href="http://localhost/tour/message.php">></a>
   </section>

   </div>    
      
      
      
</body>
</html>