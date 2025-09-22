

<?php

require_once 'connector.php';



if (isset($_POST['tour_name']) && isset($_POST['tour_description']) && isset($_FILES['tour_image'])) {

    $tourName = $_POST['tour_name'];
    $tourDescription = $_POST['tour_description'];

   
    if ($_FILES['tour_image']['error'] === UPLOAD_ERR_OK) {
        
        $tourImage = $_FILES['tour_image']['name'];
        $targetDirectory = "C:/xamp/htdocs/tour/photo";
        $targetFilePath = $targetDirectory . $tourImage;

   
        if (move_uploaded_file($_FILES['tour_image']['tmp_name'], $targetFilePath)) {
          
            $sql = "INSERT INTO tour(tour_name, tour_image, tour_description) VALUES ('$tourName', '$tourImage', '$tourDescription')";

            if (mysqli_query($dbcon, $sql)) {
                echo "<script>alert('Package $tourName is added successfully. ');</script>";
             
                
            } else {
                echo "Error: " . mysqli_error($dbcon);
            }
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "File upload error: " . $_FILES['tour_image']['error'];
    }
} else {
    echo "Missing form data.";
}
header("Location=insertandremove.html");


mysqli_close($dbcon);
?>





