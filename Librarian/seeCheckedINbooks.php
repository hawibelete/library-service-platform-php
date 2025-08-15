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
        <title>Checked In Books</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
            rel='stylesheet'>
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
                    <a class="nav-link text-dark" href="circulation.php">Circulation</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="seeCheckedINbooks.php">Checked In Books<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
            <a class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
        </nav>


        <div class="container">
            <div class="menuu">
                <center>
                    <a href="checkout.php" class="btn btn-custom">Check Out</a>
                    <a href="seeCheckedoutBooks.php" class="btn btn-custom">See Checked Out Books</a>
                    <a href="checkin.php" class="btn btn-custom">Check In</a>
                    <a href="seeCheckedINbooks.php" class="btn btn-custom">See Checked In Books</a>
                    <a href="renew.php" class="btn btn-custom">Renew</a>
                    <a href="seeHolds.php" class="btn btn-custom">Holds</a>
                    <a href="seeOverdues.php" class="btn btn-custom">Overdues</a>
                </center>
            </div>
            <center>
                <div class="table-header">
                    <h2><i>Checked In Books</i></h2>
                </div>
                <form class="form-horizontal row-fluid" action="seeCheckedINbooks.php" method="post">
                    <div class="row" style="margin:30px;">
                        <div style="padding-right:0;" class="col-md-9"><input type="text" class="form-control form-custom form-control-sm" placeholder="Search by patron id or title" name="title"></div>
                        <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                        <div style="padding-left:0;" class="col-md-1"><a href="seeCheckedINbooks.php" class="btn btn-custom btn-sm">All Checkins</a></div>
                    </div>
                </form>
            </center>
        </div>
        <div class="container-fluid">
            <?php
            $ssql = "SELECT c.BookId, b.title FROM LMS.checkin AS c INNER JOIN LMS.book AS b ON c.BookId = b.bookid";

            $rresult = $conn->query($ssql);
            $rrowcount = mysqli_num_rows($rresult);
            if (!($rrowcount)) {
                echo "<br><center><h3>No Books Checked In</h3></center>";
            }else{
            ?>
            <div class="table-content table-responsive-md shadow-lg">
                <table class="table table-striped table-hover" id="tables">

                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Patron Id</th>
                            <th>Librarian Id</th>
                            <th>Check in date</th>
                            <th>Condition</th>
                            <th>Overdue fee</th>
                        </tr>
                    </thead>
                    <tbody>


                        <?php
                        ////////////////////////////////////////////***********************************************//////////////////////////////////////////////////////



                        if (isset($_POST['submit'])) {


                            $search = $_POST['title'];
                            $sql = "SELECT c.BookId, c.PatronId, c.LibrarianId, c.checkInDate, c.conditionOfBook, c.latefee, b.title
                                            FROM LMS.checkin AS c
                                            INNER JOIN LMS.book AS b ON c.BookId = b.bookid where c.PatronId='$search' or b.title like '%$search%'";
                            // $sql = "SELECT BookId,BookTitle,Description,Availability FROM LMS.book where ISBN='$s' or Title like '%$s%'";

                            $result2 = $conn->query($sql);
                            $rowcount = mysqli_num_rows($result2);

                            while ($row = $result2->fetch_assoc()) {
                                $bookTitle = $row['title']; 
                                $PatronId = $row['PatronId'];
                                $LibrarianId = $row['LibrarianId'];
                                $CheckInDate = $row['checkInDate'];
                                $Condition = $row['conditionOfBook'];
                                $Overduefee = $row['latefee'];

                                if (!($rowcount)) {
                                    echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
                                } else {
                        ?>
                                    <tr>
                                        <td><?php echo $bookTitle ?></td>
                                        <td><?php echo $PatronId ?></td>
                                        <td><?php echo $LibrarianId ?></td>
                                        <td><?php echo $CheckInDate ?></td>
                                        <td><?php echo $Condition ?></td>
                                        <td><?php echo $Overduefee ?></td>

                                    </tr>

                                <?php  }
                            }
                        } else {

                            $sql = "SELECT c.BookId, c.PatronId, c.LibrarianId, c.checkInDate, c.conditionOfBook, c.latefee, b.title
                                            FROM LMS.checkin AS c
                                            INNER JOIN LMS.book AS b ON c.BookId = b.bookid";

                            $result = $conn->query($sql);
                            $rowcount = mysqli_num_rows($result);
                            if (!($rowcount)) {
                                echo "<br><center><h5>There are no books checked in</h5></center>"; 
                            } else {
                                while ($row = $result->fetch_assoc()) {
                                    $bookTitle = $row['title'];
                                    $PatronId = $row['PatronId'];
                                    $LibrarianId = $row['LibrarianId'];
                                    $CheckInDate = $row['checkInDate'];
                                    $Condition = $row['conditionOfBook'];
                                    $Overduefee = $row['latefee'];



                                ?> <tr>
                                        <td><?php echo $bookTitle ?></td>
                                        <td><?php echo $PatronId ?></td>
                                        <td><?php echo $LibrarianId ?></td>
                                        <td><?php echo $CheckInDate ?></td>
                                        <td><?php echo $Condition ?></td>
                                        <td><?php echo $Overduefee ?></td>

                                    </tr>
                        <?php }
                            }}
                        } ?>
                    </tbody>

                </table>
            </div>
        </div>



        <div class="footer">
            <div class="container">
                <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
            </div>
        </div>
    </body>

    </html>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>