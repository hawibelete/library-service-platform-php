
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
    <title>Checked Out Books</title>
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
                <a class="nav-link text-dark" href="seeCheckedoutBooks.php">Checked Out Books<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a  class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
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
                <h2><i>Checked Out Books</i></h2>
            </div>
            <form class="form-horizontal row-fluid" action="seeCheckedoutBooks.php" method="post">
                <div class="row" style="margin:30px;">
                    <div style="padding-right:0;" class="col-md-9"><input type="text" class="form-control form-custom form-control-sm" placeholder="Search by patron id or title" name="title"></div>
                    <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                    <div style="padding:0;" class="col-md-1"><a href="seeCheckedoutBooks.php" class="btn btn-custom btn-sm">All Checkouts</a></div>
                </div>
            </form>
        </center>
    </div>
    <div class="container-fluid">
            <?php
            $ssql = "SELECT c.BookId, b.title FROM LMS.checkout AS c INNER JOIN LMS.book AS b ON c.BookId = b.bookid where c.DateReturned is NULL";

            $rresult = $conn->query($ssql);
            $rrowcount = mysqli_num_rows($rresult);
            if (!($rrowcount)) {
                echo "<br><center><h5>There are no books checked out</h5></center>";
            }else{
            ?>
        <div class="table-content table-responsive-md shadow-lg">

            <table class="table table-striped table-hover" id="tables">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Patron Id</th>
                        <th>Librarian Id</th>
                        <th>Check out date</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th>Overdue fee</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    ////////////////////////////////////////////***********************************************//////////////////////////////////////////////////////
                    if (isset($_POST['submit'])) {


                        $search = $_POST['title'];
                        $sql2 = "SELECT c.BookId, c.PatronId, c.LibrarianId, c.CheckOutDate, c.DueDate, b.title
                                        FROM LMS.checkout AS c
                                        INNER JOIN LMS.book AS b ON c.BookId = b.bookid
                                        WHERE c.dateReturned IS NULL AND (c.PatronId = '$search' OR b.title LIKE '%$search%')";
                        // $sql = "SELECT BookId,BookTitle,Description,Availability FROM LMS.book where ISBN='$s' or Title like '%$s%'";

                        $result2 = $conn->query($sql2);
                        $rowcount = mysqli_num_rows($result2);

                        while ($row = $result2->fetch_assoc()) {
                            $bookId = $row['BookId'];
                            $bookTitle = $row['title'];
                            $PatronId = $row['PatronId'];
                            $LibrarianId = $row['LibrarianId'];
                            $CheckOutDate = $row['CheckOutDate'];
                            $dueddate = $row['DueDate'];

                            if (!($rowcount)) {
                                echo "<br><center><h3><i>No Results</i></h3></center>";
                            } else {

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
                                    <td><?php echo $PatronId ?></td>
                                    <td><?php echo $LibrarianId ?></td>
                                    <td><?php echo $CheckOutDate ?></td>
                                    <td><?php echo $dueddate ?></td>
                                    <td><?php echo $Overdue ?></td>

                                    <td>
                                        <center><?php echo $latefee ?></center>
                                    </td>

                                    </tr>

                                    <?php  }
                            }
                        } else {

                            $sql = "SELECT c.BookId, c.PatronId, c.LibrarianId, c.CheckOutDate, c.DueDate, b.title
                                    FROM LMS.checkout AS c
                                    INNER JOIN LMS.book AS b ON c.BookId = b.bookid
                                    WHERE c.DateReturned IS NULL";
                            $result = $conn->query($sql);
                            $rowcount = mysqli_num_rows($result);
                            if (!($rowcount)) {
                                echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
                            } else {
                                while ($row = $result->fetch_assoc()) {
                                    $bookId = $row['BookId'];
                                    $bookTitle = $row['title'];
                                    $PatronId = $row['PatronId'];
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
                                        <td><?php echo $PatronId ?></td>
                                        <td><?php echo $LibrarianId ?></td>
                                        <td><?php echo $CheckOutDate ?></td>
                                        <td><?php echo $dueddate ?></td>
                                        <td><?php echo $Overdue ?></td>

                                        <td>
                                            <center><?php echo $latefee ?></center>
                                        </td>

                                        </tr>
                            <?php  }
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
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>