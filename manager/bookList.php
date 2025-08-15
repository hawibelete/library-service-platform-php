<?php
session_start();
if (isset($_SESSION['manager']) && !empty($_SESSION['manager'])) {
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

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Book List</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/Managerstyles.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>

    </head>

    <body>

        <nav class="navbar navbar-expand-lg navbar-light bg-light">

            <a class="navbar-brand text-dark" href="#">LMS</a>

            <ul class="navbar-nav mr-auto d-flex flex-row">

                <li class="nav-item">
                    <a class="nav-link text-dark" href="managerHomepage.php">Home</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="lists.php">Lists</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="bookList.php">List Of All Items<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
            <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
        </nav>

        <!-- Navbar -->
        <div class="wrapper">
            <div class="container">


                <div>
                    <div class="menuu">
                        <center>
                            <a href="bookList.php" class="btn btn-custom">List Of All Items</a>
                            <a href="seeAllPatrons.php" class="btn btn-custom">List Of All Patrons</a>
                            <a href="seeAllLibrarians.php" class="btn btn-custom">List Of All Librarians</a>
                        </center>
                    </div>
                    <center><br>
                        <div>
                            <?php $sql1 = "SELECT COUNT(*) AS TotalBooks FROM lms.book;";
                            $result1 = $conn->query($sql1);
                            while ($row1 = $result1->fetch_assoc()) {
                                $TotalLibrarians = $row1['TotalBooks'];
                            }
                            ?>
                            <h5> There are a total of<?php echo " " . "$TotalLibrarians" . " "; ?>books in the system </hs>
                        </div><br>
                        <form class="form-horizontal row-fluid" action="bookList.php" method="post">
                            <div class="input-group search-bar row" style="margin:20px 0; width:70%">
                                <div style="padding-right:0;" class="col-10"><input type="text" class="form-control" placeholder="Search by Title or ISBN or Call Number" name="title"></div>
                                <div style="padding-left:0;" class="col-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                                <div style="padding-left:0;" class="col-md-1"><a href="bookList.php" class="btn btn-custom btn-sm">All Books</a></div>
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
                                                            echo "<font color=\"yellow\">AVAILABLE</font>";
                                                        else
                                                            echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                        ?> </h6>
                                                <p class="card-text"> <?php echo $Description ?></p>
                                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                                <center><a href="bookDetails.php?id1=<?php echo $BookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom"  style="background-color:#e5e4e0; color: black">Details</a></center>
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
                                                        echo "<font color=\"yellow\">AVAILABLE</font>";
                                                    else
                                                        echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                    ?> </h6>
                                            <p class="card-text"> <?php echo $Description ?></p>
                                            <h5 class="card-text"> <?php echo $Type ?></h5>  
                                            <center><a href="bookDetails.php?id1=<?php echo $bookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom"  style="background-color:#e5e4e0; color: black">Details</a></center>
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
                                                <a href="bookDetails.php?id1=<?php echo $bookId; ?>&page=<?php echo "booklist"; ?>" class="btn btn-custom" style="background-color:#e5e4e0; color: black">Details</a>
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
        <!-- Footer -->
        <div class="footer">
            <div class="container">
                <b class="copyright">© 2024 Library Management System </b>All rights reserved.
            </div>
        </div>

        <script src="scripts.js"></script>
    </body>

    </html>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>