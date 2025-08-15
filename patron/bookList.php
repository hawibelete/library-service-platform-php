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

    $hold = "no";

    $sql1 = "SELECT PatronId FROM lms.hold WHERE PatronId='$PatronId'";
    $result = $conn->query($sql1);

    if ($row = $result->fetch_assoc()) {
        $hold = "yes";
    }

    $sql2 = "SELECT PatronId FROM lms.checkout WHERE PatronId='$PatronId' AND DateReturned IS NULL";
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
        <title>Book List</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/homepage.css" rel="stylesheet">
        <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>

        <style>
            .card.card-custom {
                background-color: #e5e4e0;
                padding: 10%, 5% !important;
                margin: 5px !important;
                border: 3px solid black;
                border-radius: 10px;
            }

            .card-body h5 {
                color: #000;
                font-size: 1.2rem;
            }

            .card-body p {
                color: #000;
                font-size: 0.9rem;
                line-height: 1.5em;
            }
        </style>
    </head>

    <body>
        <div class="navvbarr">
            <nav class="navbar bg-transparent navbar-expand-lg">

                <a class="navbar-brand" href="#">LMS</a>

                <ul class="navbar-nav mr-auto d-flex flex-row">
                    <li class="nav-item active">
                        <a class="nav-link text-dark" href="HomePage.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-dark" href="HomePage.php#services">Services</a>
                        <ul class="sub-menu" style="z-index: 100;">
                            <li><a class="nav-link text-dark" href="placehold.php">Place hold</a></li>
                            <li><a class="nav-link text-dark" href="booklist.php">See all books</a></li>
                            <li><a class="nav-link text-dark" href="seeHolds.php">See holds</a></li>
                            <li><a class="nav-link text-dark" href="seeCheckedOutBooks.php">See checked out books</a></li>
                            <li><a class="nav-link text-dark" href="seeOverdues">See overdue books</a></li>
                            <li><a class="nav-link text-dark" href="requestBook.php">Request a book</a></li>
                        </ul>

                    </li>


                    <li class="nav-item">
                        <a class="nav-link text-dark" href="HomePage.php#aboutus">About Us</a>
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
        <!-- Navbar -->
        <div class="wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-2">
                        <div class="sidebar-box">
                            <ul class="list-unstyled sidebar-list">
                                <a href="bookList.php">
                                    <li>All Books</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'action'; ?>">
                                    <li>Action</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'adventure'; ?>">
                                    <li>Adventure</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'animation'; ?>">
                                    <li>Animation</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'comedy'; ?>">
                                    <li>Comedy</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'crime'; ?>">
                                    <li>Crime</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'children'; ?>">
                                    <li>Children</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'Cyberpunk'; ?>">
                                    <li>Cyberpunk</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'Classics'; ?>">
                                    <li>Classics</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'ContemporaryFiction'; ?>">
                                    <li>Contemporary</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'drama'; ?>">
                                    <li>Drama</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'scifi'; ?>">
                                    <li>Sci fi</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'history'; ?>">
                                    <li>History</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'fantasy'; ?>">
                                    <li>Fantasy</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'horror'; ?>">
                                    <li>Horror</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'romance'; ?>">
                                    <li>Romance</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'thriller'; ?>">
                                    <li>Thriller</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'mystery'; ?>">
                                    <li>Mystery</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'historical-fiction'; ?>">
                                    <li>Historical Fiction</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'self-help'; ?>">
                                    <li>Self-Help</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'journals'; ?>">
                                    <li>Journals</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'articles'; ?>">
                                    <li>Articles</li>
                                </a>
                                <a href="bookList.php?id=<?php echo 'research-papers'; ?>">
                                    <li>Research Papers</li>
                                </a>
                            </ul>
                        </div>
                    </div>

                    <div class="col-10">
                        <center>
                            <form class="form-horizontal row-fluid" action="bookList.php" method="post">
                                <div class="input-group search-bar row" style="margin-top:30px; width:70%">
                                    <div style="padding-right:0;" class="col-11"><input type="text" class="form-control" placeholder="Search by Title or ISBN or Call Number" name="title"></div>
                                    <div style="padding-left:0;" class="col-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                                </div>
                            </form>
                        </center>

                        <div class="lists">
                            <?php

                            if (isset($_GET['id'])) {
                                $category = $_GET['id'];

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

                                            <div class="card card-custom">
                                                <div class="card-body">
                                                    <h5 class="card-title"> <?php echo $BookTitle ?></h5>
                                                    <h6> <?php if ($Availability > 0)
                                                                echo "<font color=\"green\">AVAILABLE</font>";
                                                            else
                                                                echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                            ?> </h6>
                                                    <p class="card-text"> <?php echo $Description ?></p>
                                                    <h5 class="card-text"> <?php echo $Type ?></h5>  
                                                    <center><a href="bookDetails.php?id=<?php echo $BookId; ?>" class="btn btn-custom btn-sm">Details</a>
                                                        <?php
                                                        if ($Availability > 0 && $hold != "yes" && $Type == "circulation") { ?>
                                                            <a href="placeHold_request.php?id1=<?php echo $BookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom btn-sm">Place Hold</a>

                                                        <?php  } ?>
                                                    </center>
                                                </div>
                                            </div>
                                        <?php  }
                                    }
                                }
                            } else if (isset($_POST['submit'])) {   //notetofuturehawi else display all books


                                $s = $_POST['title'];
                                $sql1 = "select BookId,Title,Description,Availability,Type from lms.book where ISBN='$s' or Title like '%$s%' or CallNumber='$s'";
                                // $sql = "SELECT BookId,BookTitle,Description,Availability FROM LMS.book where ISBN='$s' or Title like '%$s%'";

                                $result = $conn->query($sql1);
                                $rowcount = mysqli_num_rows($result);

                                while ($row = $result->fetch_assoc()) {
                                    $bookId = $row['BookId'];
                                    $BookTitle = $row['Title'];
                                    $Description = $row['Description'];
                                    $Availability = $row['Availability'];
                                    $Type = $row['Type'];

                                    if (!($rowcount)) {
                                        echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
                                    } else {



                                        ?>

                                        <div class="card card-custom">
                                            <div class="card-body">
                                                <h5 class="card-title"> <?php echo $BookTitle ?></h5>
                                                <h6> <?php if ($Availability > 0)
                                                            echo "<font color=\"green\">AVAILABLE</font>";
                                                        else
                                                            echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                        ?> </h6>
                                                <p class="card-text"> <?php echo $Description ?></p>
                                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                                <center><a href="bookDetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom btn-sm">Details</a>
                                                    <?php
                                                    if ($Availability > 0 && $hold != "yes" && $Type == "circulation") { ?>
                                                        <a href="placeHold_request.php?id1=<?php echo $bookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom btn-sm">Place Hold</a>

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
                                                        echo "<font color=\"green\">AVAILABLE</font>";
                                                    } else {
                                                        echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                    }
                                                    ?>
                                                </h6>
                                                <p class="card-text"><?php echo $Description ?></p>
                                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                                <center>
                                                    <a href="bookDetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom">Details</a>
                                                    <?php
                                                    if ($Availability > 0 && $hold != "yes" && $Type == "circulation") {
                                                    ?>
                                                        <a href="placeHold_request.php?id1=<?php echo $bookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom">Place Hold</a>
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
                    </div>
                </div>
            </div>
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