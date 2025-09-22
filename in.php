<?php
// This PHP section allows you to define variables or perform server-side operations

// Define an array of tour packages
$tourPackages = array(
    "Simien Mountains National Park" => "Mountain in Ethiopia",
    "Lalibela" => "Town in Ethiopia",
    "Erta Ale and Denakil Depression" => "Shield volcano in Ethiopia",
    "Fasiledes Ghebbi" => "Historical landmark in Gondar",
    "Blue Nile River" => "River in Africa",
    "Korean" => "Historical places in Korea",
    "Brazil" => "Tourist attractions",
    "America" => "Tourist attractions",
    "Mexico" => "Tourist attractions",
    "Paris" => "Tourist attractions",
    "Dubai" => "Tourist attractions",
    "Egypt" => "Tourist attractions",
    "South Africa" => "Tourist attractions",
    "Greece" => "Tourist attractions",
    "China" => "Tourist attractions"
);

// Function to display the tour packages
function displayTourPackages($packages)
{
    echo "<ul>";
    foreach ($packages as $package => $description) {
        echo "<li><strong>$package:</strong> $description</li>";
    }
    echo "</ul>";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Tour and Travel</title>
</head>

<body>

    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="package.php">Packages</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h1>Looking for adventure?</h1>
        <p>Explore our website for exciting tours and travel packages!</p>
        <a href="package.php">EXPLORE NOW</a>
    </section>

    <section>
        <h2>Package Overview</h2>
        <p>Seeking relaxation and rejuvenation? Check out our popular tour packages:</p>
        <?php
        // Display the tour packages using the displayTourPackages function
        displayTourPackages($tourPackages);
        ?>
    </section>

    <section>
        <h2>Native Traditions</h2>
        <p>Experience the rich cultural heritage with our native traditions tour.</p>
    </section>

    <section>
        <h2>Family Fun</h2>
        <p>Create unforgettable memories with our family-friendly tour activities.</p>
    </section>

    <section>
        <h2>Book now and let us take care of every detail</h2>
        <p>Check out our tour packages and make your reservation today!</p>
        <a href="booking.php">Book Now</a>
    </section>

    <section>
        <h2>Adventure awaits!</h2>
        <p>Discover our latest tour packages and travel deals.</p>
        <p>Whether you're a thrill-seeker or a nature-lover, we have the perfect tour for you.</p>
        <a href="package.php">Find Out More</a>
    </section>

    <footer>
        <section>
            <h3>Contact</h3>
            <p>Address: Addis Ababa Bole</p>
            <p>Phone: 0904082173</p>
            <p>Hour: 10:00-18:00, Mon-Sat</p>
        </section>

        <section>
            <h3>Follow Us</h3>
            <ul>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Instagram</a></li>
            </ul>
        </section>
    </footer>

</body>

</html>
