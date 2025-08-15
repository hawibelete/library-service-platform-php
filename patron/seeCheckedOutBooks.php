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
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LMS</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/homepage.css" rel="stylesheet">
        <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
            rel='stylesheet'>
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
            <center>
                <div class="table-header">
                    <h2><i>Your Checked Out Books</i></h2>
                </div>
            </center>
        </div>
        <div class="container-fluid">
            <?php

            $sql = "SELECT c.BookId, c.PatronId, c.LibrarianId, c.CheckOutDate, c.DueDate, b.title
            FROM LMS.checkout AS c
            INNER JOIN LMS.book AS b ON c.BookId = b.bookid
            WHERE c.dateReturned IS NULL and c.PatronId =$PatronId";

            $result = $conn->query($sql);
            $rowcount = mysqli_num_rows($result);
            if (!($rowcount)) {
                echo "<br><center><h5>You didn't check out any book</h5></center>"; 
            } else {
            ?>
            <div class="table-content table-responsive-md shadow-lg">

                <table class="table table-striped table-hover" id="tables">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Librarian Id</th>
                            <th>Check out date</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Overdue fee</th> <!-- notetofuturehawi notification to the user -->
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        while ($row = $result->fetch_assoc()) {
                            $bookId = $row['BookId'];
                            $bookTitle = $row['title'];
                            $LibrarianId = $row['LibrarianId'];
                            $CheckOutDate = $row['CheckOutDate'];
                            $dueddate = $row['DueDate'];

                            $dueDate = new DateTime($row['DueDate']);

                            $currentDate = new DateTime();

                            if ($dueDate < $currentDate) {
                                $interval = $currentDate->diff($dueDate);
                                $latefee = ($interval->days) * 10;
                                $Overdue = "Overdue";
                            } else {
                                $latefee = "-";
                                $Overdue = "Not Overdue";
                            }



                            /////////////////////////////////////////get librarian id using session

                            if ($Overdue == "Overdue") {
                        ?>
                                <tr style="background-color: rgb(255, 173, 173)">
                                <?php
                            } else {
                                ?>
                                <tr>
                                <?php
                            }
                                ?>


                                <td><?php echo $bookTitle ?></td>
                                <td><?php echo $LibrarianId ?></td>
                                <td><?php echo $CheckOutDate ?></td>
                                <td><?php echo $dueddate ?></td>
                                <td><?php echo $Overdue ?></td>
                                <td>
                                    <center><?php echo $latefee ?></center>
                                </td>

                                </tr>
                            <?php } }?>
                    </tbody>


                </table>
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