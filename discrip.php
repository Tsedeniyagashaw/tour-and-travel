<!DOCTYPE html>
<html>
    
<head>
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
                 
            background : url(photo/stylish-glowing-digital-red-lines-banner_1017-23964.jpg);
                   background-repeat: no-repeat;
                   background-size: cover;
        
                width: 100%;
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
          
            
         
           
           .main-title{
            color: lightslategray;
            padding-bottom: 10px;
            font-size: 15px;

        
           }
         
               

        .container {
            display: flex;
            justify-content: space-between;
          
        }

        .form-container {
            width: 85%;
            height: auto;
           
            padding: 20px;
          
            border-radius: 5px;
            border: 4px solid  white;
            margin-top: 100px;
            margin-left: 100px;
            background: transparent;
            color: white;
        }

        .form-container h2 {
            text-align: center;
            color: white;
        }

        .form-container label {
            display: block;
            margin-bottom: 10px;
        }
       

        .form-container input[type="text"],
        .form-container textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        .form-container input[type="file"] {
            margin-bottom: 10px;
            margin-top: 10px;
        }

        .form-container .btn-container {
            text-align: right;
        }

        .form-container input[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-form {
            width: 40%;
            padding: 20px;
            background: transparent;
            border: 4px solid  white;
            margin-top: 100px;
            color: white;
           
        }

        .delete-form label {
            display: block;
            margin-bottom: 10px;
            color: white;
        }

        .delete-form input[type="text"] {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        .delete-form button[type="submit"] {
            padding: 10px 20px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
                <li > <a href="file:///C:/xamp/htdocs/tour/insertandremove.html"><img src="2305px-Font_Awesome_5_regular_star_grey.svg.png" alt="" width="20" length="20"> <span>Testimonials</span></a></li>
                <li><a href="#"> <img src="icone-point-d-interrogation-question-gris.png" alt="" width="20" length="20"> <span>FAQ</span></a></li>
                <li><a href="message.php"><img src="photo/grr.jpg" alt="" width="20" length="20"> <span>Messages</span></a></li>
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
        </div> 

        <div class="form-container">
            <h2>Insert New Package</h2>
            <form action="discription.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="tour_name">Tour Name:</label>
                    <input type="text" id="tour_name" name="tour_name" required>
                </div>
                <div class="form-group">
                    <label for="tour_description">Description:</label>
                    <textarea id="tour_description" name="tour_description"></textarea>
                </div>
                <div class="form-group">
                    <label for="tour_image">Tour Image:</label>
                    <input type="file" id="tour_image" name="tour_image" required>
                </div>
                <div class="form-group">
                    <label for="smallimg1">Small Image:</label>
                    <input type="file" id="smallimg1" name="smallimg1" required>
                </div>
                <div class="form-group">
                    <label for="smallimg2">Small Image:</label>
                    <input type="file" id="smallimg2" name="smallimg2" required>
                </div>
                <div class="form-group">
                    <label for="smallimg3">Small Image:</label>
                    <input type="file" id="smallimg3" name="smallimg3" required>
                </div>
                <div class="form-group">
                    <label for="smallimg4">Small Image:</label>
                    <input type="file" id="smallimg4" name="smallimg4" required>
                </div>
               
                <div class="form-group">
                    <label for="tour_details">Details:</label>
                    <textarea id="tour_details" name="tour_details" cols="500px"  rows="10px"></textarea>
                </div>
                <div class="btn-container">
                    <input type="submit" name="add" value="Add Tour details">
                  
                   
                </div>
            </form> 
          
        </div>
    </div>

    <?php




require_once 'connector.php';



if (isset($_POST['tour_name']) && isset($_POST['tour_description']) && isset($_FILES['tour_image'])) {

    $tourName = $_POST['tour_name'];
    $tourDescription = $_POST['tour_description'];
    $tourImage = $row['tour_image'];
    $small1 = $row['smallimg1'];
    $small2 = $row['smallimg2'];
    $small3 = $row['smallimg3'];
    $small4 = $row['smallimg4'];

   
    $tourDetails = $row['tour_details'];

    if ($_FILES['tour_image']['error'] === UPLOAD_ERR_OK) {
   
        $tourImage = $_FILES['tour_image']['name'];
        $targetDirectory = "C:/xamp/htdocs/tour/photo"; 
        $targetFilePath = $targetDirectory . $tourImage;

       
        if (move_uploaded_file($_FILES['tour_image']['tmp_name'], $targetFilePath)) {
            
            $sql = "INSERT INTO tour(tour_name, tour_image, tour_description,smallimg1,smallimg2,smallimg3,smallimg4,tour_details) 
            VALUES ('$tourName', '$tourImage', '$tourDescription','$small1','$small2','$small3','$small4','$tourDetails')";

            if (mysqli_query($dbcon, $sql)) {
                echo "<script>alert('Package $tourName is added successfully.');</script>";
            
            } else {
                echo "Error: " . mysqli_error($dbcon);
            }
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "File upload error: " . $_FILES['tour_image']['error'];
    }
} 

mysqli_close($dbcon);
?>














</body>
</html>
