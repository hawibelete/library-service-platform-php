<?php
session_start();
if (isset($_SESSION['LibrarianId']) && !empty($_SESSION['LibrarianId'])) {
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

        <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">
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

        <nav class="navbar navbar-expand-lg navbar-light bg-light">

            <a class="navbar-brand text-dark" href="#">LMS</a>

            <ul class="navbar-nav mr-auto d-flex flex-row">

                <li class="nav-item">
                    <a class="nav-link text-dark" href="librarianHomepage.php">Home</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="books.php">Books</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="bookList.php">Book List<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
            <a  class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
        </nav>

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
                        <div class="menuu">
                            <center>
                                <a href="bookList.php" class="btn btn-custom">All Books</a>
                                <a href="addBook.php" class="btn btn-custom">Add Book</a>
                                <a href="removeBook.php" class="btn btn-custom">Remove Book</a>
                                <a href="editBookDetails.php" class="btn btn-custom">Edit Book Details</a>
                            </center>
                        </div>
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
                                                    <center><a href="bookDetails.php?id=<?php echo $BookId; ?>" class="btn btn-custom">Details</a></center>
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

                                    if (!($rowcount)) {
                                        echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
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
                                                            echo "<font color=\"green\">AVAILABLE</font>";
                                                        else
                                                            echo "<font color=\"red\">NOT AVAILABLE</font>";
                                                        ?> </h6>
                                                <p class="card-text"> <?php echo $Description ?></p>
                                                <h5 class="card-text"> <?php echo $Type ?></h5>  
                                                <center><a href="bookDetails.php?id=<?php echo $bookId; ?>" class="btn btn-custom">Details</a></center>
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