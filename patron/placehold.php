<?php
session_start();
if (isset($_SESSION['PatronId']) && !empty($_SESSION['PatronId'])) {

?>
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
    $PatronId = $_SESSION['PatronId'];
    $sql1 = "select PatronId from lms.hold where PatronId='$PatronId'";
    $result = $conn->query($sql1);

    $hold = "no";
    if ($row = $result->fetch_assoc()) {
        $hold = "yes";
    }
    $sql2 = "select PatronId from lms.checkout where PatronId='$PatronId' and DateReturned IS NULL";
    $result = $conn->query($sql2);
    if ($row = $result->fetch_assoc()) {
        $hold = "yes";
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Place Hold</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
            integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link type="text/css" href="css/homepage.css" rel="stylesheet">
        <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">

    </head>

    <body>
        <div class="navvbarr">
            <nav class="navbar bg-transparent navbar-expand-lg">

            <a class="navbar-brand" href="#">LMS</a>

                <ul class="navbar-nav mr-auto d-flex flex-row">
                    <li class="nav-item active">
                        <a class="nav-link" href="HomePage.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="HomePage.php#services">Services</a>
                        <ul class="sub-menu" style="z-index: 100;">
                            <li><a class="nav-link" href="placehold.php">Place hold</a></li>
                            <li><a class="nav-link" href="booklist.php">See all books</a></li>
                            <li><a class="nav-link" href="seeHolds.php">See holds</a></li>
                            <li><a class="nav-link" href="seeCheckedOutBooks.php">See checked out books</a></li>
                            <li><a class="nav-link" href="seeOverdues">See overdue books</a></li>
                            <li><a class="nav-link" href="requestBook.php">Request a book</a></li>
                        </ul>

                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="HomePage.php#aboutus">About Us</a>
                    </li>

                </ul>
                <form class="form-inline d-flex flex-row-reverse" action="bookList.php" method="post">
                    <a href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:40px;"></a>
                    <button class="btn btn btn-outline-dark text-dark btn-sm" type="submit" name="submit">Search</button>
                    <input class="form-control form-control-sm mr-sm-2  border border-dark bg-transparent text-dark" name="title" type="text" placeholder="Search for a book">
                </form>
                </a>
            </nav>
        </div>


        <div class="container">
            <div class="form">
                <center>
                    <div class="header">
                        <h2>Place Hold</h2>
                    </div>
                    <form action="placehold.php" method="post">
                        <div class="row" style="margin-top:30px;">
                            <div style="padding-right:0;" class="col-md-10"><input type="text" class="form-control form-custom form-control-sm" placeholder="Search by title or ISBN" name="title"></div>
                            <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                            <div style="padding-left:0;" class="col-md-1"><a href="placehold.php" class="btn btn-custom btn-sm">All Books</a></div>
                        </div>
                </form>
                </center>
            </div>
            <br>
            <?php

            if (isset($_POST['submit'])) {


                // if ($hold == "yes") {
                //     echo "<center><div style=\"background-color:pink; padding:30px\"><p>Looks like you've already got a hold on one book! You'll need to wait until that hold is resolved before placing another one.</p></div> </center> ";
                // }

                $s = $_POST['title'];
                $sql1 = "select BookId,Title,Description,Availability,Type from lms.book where ISBN='$s' or Title like '%$s%'";
                // $sql = "SELECT BookId,BookTitle,Description,Availability FROM LMS.book where ISBN='$s' or Title like '%$s%'";

                $result = $conn->query($sql1);
                $rowcount = mysqli_num_rows($result);

                if ($rowcount < 1) {
            ?> <div>
                        <center>
                            <h2><b><i>No Results</i></b></h2>
                        </center>
                    </div> <?php
                        } else {
                            while ($row = $result->fetch_assoc()) {
                                $bookId = $row['BookId'];
                                $BookTitle = $row['Title'];
                                $Description = $row['Description'];
                                $Availability = $row['Availability'];
                                $Type = $row['Type'];



                            ?>

                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title"> <?php echo $BookTitle ?></h5>
                                <h6> <?php if ($Availability > 0)
                                            echo "<font color=\"yellow\">AVAILABLE</font>";
                                        else
                                            echo "<font color=\"red\">NOT AVAILABLE</font>";
                                        ?> </h6>
                                <p class="card-text"> <?php echo $Description ?></p>
                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                <center><a href="bookdetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom btn-sm" style="background-color: #e5e4e0; color:black">Details</a>
                                    <?php
                                    if ($Availability > 0 && $hold != "yes" && $Type == "circulation") { ?>
                                        <a href="placeHold_request.php?id1=<?php echo $bookId; ?>&page=<?php echo "ph"; ?>" class="btn btn-custom btn-sm" style="background-color: #e5e4e0; color:black">Place Hold</a>


                                    <?php  } ?>
                                </center>
                            </div>
                        </div>
                    <?php  }
                        }
                    } else {
                        $sql1 = "SELECT BookId, Title, Description, Availability, Type FROM lms.book";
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
                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $BookTitle ?></h5>
                                <h6>
                                    <?php
                                    if ($Availability > 0) {
                                        echo "<font color=\"yellow\">AVAILABLE</font>";
                                    } else {
                                        echo "<font color=\"red\">NOT AVAILABLE</font>";
                                    }
                                    ?>
                                </h6>
                                <p class="card-text"><?php echo $Description ?></p>
                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                <center>
                                    <a href="bookdetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom btn-sm" style="background-color: #e5e4e0; color:black">Details</a>
                                    <?php
                                    if ($Availability > 0 && $hold != "yes" && $Type == "circulation") {
                                    ?>
                                        <a href="placeHold_request.php?id1=<?php echo $bookId; ?>&page=<?php echo "ph"; ?>" class="btn btn-custom btn-sm" style="background-color: #e5e4e0; color:black">Place Hold</a>
                                    <?php
                                    }
                                    ?>
                                </center>
                            </div>
                        </div>
            <?php
                            }
                        }
                    }
            ?>

        </div>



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


    </body>

    </html>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>