<?php

$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";

// Create connection
$conn = mysqli_connect($dbservername, $dbusername, $dbpassword);

// Check connection
if (!$conn) {
    echo "Connected unsuccessfully";
    die("Connection failed: " . mysqli_connect_error());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link type="text/css" href="css/homepage.css" rel="stylesheet">
    <style>
        .service-item {
            background-color: var(--secondary-color);
            width: 80%;
            text-align: center;
            font-weight: bold;
            margin: 3px auto;
            padding: 1.5em;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="mynav shadow" style="margin-bottom:10px; background-image: url('img/library.jpg');">
        <div class="overlay">
            <nav class="navbar navbar-expand-lg  fixed-top">

                <a class="navbar-brand" href="publicHomePage.php">LMS</a>

                <ul class="navbar-nav mr-auto d-flex flex-row">
                    <li class="nav-item active">
                        <a class="nav-link" href="publicHomePage.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                        <ul class="sub-menu">
                            <li><a class="nav-link" href="publicBookList.php">See all books</a></li>
                        </ul>

                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="#aboutus">About Us</a>
                    </li>

                </ul>
                <form class="form-inline d-flex flex-row-reverse" action="publicBookList.php" method="post">
                    <a class="form-inline d-flex flex-row-reverse mr-4" href="../login.php" class="btn btn-custom">Log In</a>
                    <button class="btn btn btn-outline-light text-light btn-sm" type="submit" name="submit">Search</button>
                    <input class="form-control form-control-sm mr-sm-2  border border-light bg-transparent text-light" type="text" name="title" placeholder="Search for a book">
                </form>
                </a>
            </nav>

            <div class="headertext">
                <h3>Welcome to Library Management System</h3>
                <p>Explore our collection and conveniently place holds on books online.</p>
                <p>login now</p>
                <a href="../login.php"> <button class="btn btn btn-custom" type="submit" style="font-size: 0.75rem;">Log In</button></a>

            </div>
        </div>
    </div><!-- end of mynav -->
    <b>

    </b>
    <div class="lists">
        <div class="headerr">
            <h3>Popular Books</h3>
        </div>
        <div style="margin: 30px; margin-top:0" class="bookslist row">
            <?php
            $sql1 = "SELECT BookId, COUNT(*) AS CirculationCount
                                            FROM lms.checkout
                                            GROUP BY BookId
                                            ORDER BY CirculationCount DESC
                                            LIMIT 5";
            $result1 = $conn->query($sql1);
            while ($row1 = $result1->fetch_assoc()) {
                $BookId = $row1['BookId'];
                $CirculationCount = $row1['CirculationCount'];

                $sql2 = "select * from LMS.Book where BookId='$BookId'";
                $result = $conn->query($sql2);
                $rowcount = mysqli_num_rows($result);

                while ($row = $result->fetch_assoc()) {
                    $bookId = $row['BookId'];
                    $BookTitle = $row['Title'];
                    $Description = $row['Description'];
                    $Availability = $row['Availability'];
                    $Type = $row['Type'];

                    if (!$rowcount) {
                        echo "<br><center><h2><b><i>No Books Available</i></b></h2></center>";
                    } else {
            ?>
                        <div class="card card-custom col">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $BookTitle ?></h5>
                                <h6>
                                    <?php
                                    if ($Availability > 0) {
                                        echo "<font color=\"green\">AVAILABLE</font>";
                                    } else {
                                        echo "<font color=\"red\">NOT AVAILABLE</font>";
                                    }
                                    ?>
                                </h6>
                                <p class="card-text"><?php echo $Description ?></p>
                                <p class="card-text"> <?php echo $Type ?></p>  
                                <center>
                                    <a href="publicBookDetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom">Details</a>

                                </center>
                            </div>
                        </div>
            <?php
                    }
                }
            } ?>

            <!-- **************************************************************************************************************************************** -->

        </div>

        <div class="headerr">
            <h3>Newly Added</h3>
        </div>
        <div style="margin: 30px; margin-top:0" class="bookslist row">
            <?php
            $sql1 = "SELECT * FROM LMS.Book ORDER BY DateAdded DESC LIMIT 5";
            $result = $conn->query($sql1);
            $rowcount = mysqli_num_rows($result);

            while ($row = $result->fetch_assoc()) {
                $bookId = $row['BookId'];
                $BookTitle = $row['Title'];
                $Description = $row['Description'];
                $Availability = $row['Availability'];
                $Type = $row['Type'];

                if (!$rowcount) {
                    echo "<br><center><h2><b><i>No Books Available</i></b></h2></center>";
                } else {
            ?>
                    <div class="card-custom card col">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $BookTitle ?></h5>
                            <h6>
                                <?php
                                if ($Availability > 0) {
                                    echo "<font color=\"green\">AVAILABLE</font>";
                                } else {
                                    echo "<font color=\"red\">NOT AVAILABLE</font>";
                                }
                                ?>
                            </h6>
                            <p class="card-text"><?php echo $Description ?></p>
                            <p class="card-text"> <?php echo $Type ?></p>  
                            <center>
                                <a href="publicBookDetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom">Details</a>

                            </center>
                        </div>
                    </div>
            <?php
                }
            }    ?>

        </div>
        <!-- **************************************************************************************************************************************** -->

        <div class="headerr">
            <h3>Science Fiction Books</h3>
        </div>
        <div style="margin: 30px; margin-top:0" class="bookslist row">
            <?php
            $category = "scifi";
            $sql1 = "select BookId from lms.category where CategoryName like '%$category%'";
            $result = $conn->query($sql1);
            $rowcount = mysqli_num_rows($result);
            if (!($rowcount)) {
                echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
            } else {
                while ($row = $result->fetch_assoc()) {

                    $BookId = $row['BookId'];
                    $sql2 = "select BookId,Title,Description,Availability,Type from lms.book where BookId='$BookId'";
                    // $sql = "SELECT BookId,BookTitle,Description,Availability FROM LMS.book where ISBN='$s' or Title like '%$s%'";

                    $result2 = $conn->query($sql2);
                    while ($row = $result2->fetch_assoc()) {
                        $BookTitle = $row['Title'];
                        $Description = $row['Description'];
                        $Availability = $row['Availability'];
                        $Type = $row['Type'];



            ?>

                        <div class="card-custom card col">
                            <div class="card-body">
                                <h5 class="card-title"> <?php echo $BookTitle ?></h5>
                                <h6> <?php if ($Availability > 0)
                                            echo "<font color=\"green\">AVAILABLE</font>";
                                        else
                                            echo "<font color=\"red\">NOT AVAILABLE</font>";
                                        ?> </h6>
                                <p class="card-text"> <?php echo $Description ?></p>
                                <p class="card-text"> <?php echo $Type ?></p>  
                                <center><a href="publicBookDetails.php?id=<?php echo $BookId; ?>" class="btn btn-custom">Details</a>

                                </center>
                            </div>
                        </div>
            <?php  }
                }
            }       ?>


        </div>
    </div> <!-- end of the book lists -->

    <div class="services" id="services">
        <div class="headerr">
            <h3>Services</h3>
        </div>
        <p class="service-item">
            Place Hold
        </p>
        <p class="service-item">
            See All Books
        </p>
        <p class="service-item">
            See Holds
        </p>
        <p class="service-item">
            See Checked Out Books
        </p>
        <p class="service-item">
            See Overdues
        </p>
        <p class="service-item">
            Request a Book
        </p>
    </div> <!-- end of service -->

    <div class="about-us" id="aboutus">
        <h2>About Us</h2>
        <p>Welcome to our library! We're passionate about books, learning, and community.</p>
        <p>Our mission is to connect readers with captivating stories, provide a cozy space for exploration, and foster a love for lifelong learning.</p>
        <p>We are open from 9am to 2am on weekdays and from 9am to 12am on weekends, ensuring you have enough time to indulge in your reading adventures.</p>
        <p>Borrowing Policy: For our valued members, we offer free borrowing options. To borrow a book, simply sign up for an account and begin your literary journey with us!</p>
    </div> <!-- end of aboutus -->

</body>

<footer class="footer-custom text-white text-start" style="background-color: #23242a;">
    <div class="container-fluid p-4">
        <div class="row mt-4">
            <div class="col-lg-4 mb-4">
                <h5 class="text-uppercase mb-4">About the Library</h5>
                <hr style="border-top: 1px solid #ffffff">
                <p>
                    Our mission is to link readers with engaging narratives, offer a welcoming environment for exploration, and cultivate a passion for continuous learning.
                </p>
                <p class="mt-2">
                    This library is open to the public and offers free book borrowing services.
                </p>
            </div>
            <div class="col-lg-2 offset-lg-1 mb-4">
                <h5 class="text-uppercase mb-4">Location</h5>
                <hr style="border-top: 1px solid #ffffff;">
                <ul class="list-unstyled">
                    <li>
                        <p class="text-white mt-4">Addis Ababa</p>
                    </li>
                    <li>
                        <p class="text-white mt-3">Churchil Street</p>
                    </li>
                    <li>
                        <p class="text-white mt-3">near Churchil hotel</p>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 offset-lg-1 mb-4">
                <h5 class="text-uppercase mb-4">Operating Hours</h5>

                <table class="table text-center text-white">
                    <tbody class="font-weight-normal">
                        <tr>
                            <td>Mon - Fri:</td>
                            <td>9am - 2am</td>
                        </tr>
                        <tr>
                            <td>Sat - Sun:</td>
                            <td>9am - 12am</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
        <b class="copyright text-white">&copy; 2024 XXXXXX Library </b>All rights reserved.
    </div>
</footer>


</html>