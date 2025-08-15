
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
    <title>LMS</title>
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
            <li class="nav-item">
                <a class="nav-link text-dark" href="checkout.php">Check Out</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item active">
                <a class="nav-link text-dark" href="holdcheckout.php">Hold Check Out<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a  class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
    </nav>

    <div class="container">
        <div class="menuu">
            <center>
                <a href="checkout.php" class="btn btn-custom">Check Out</a>
                <a href="seeCheckedoutBooks.php" class="btn btn-custom">See Your Checked Out Books</a>
                <a href="checkin.php" class="btn btn-custom">Check In</a>
                <a href="seeCheckedINbooks.php" class="btn btn-custom">See Checked In Books</a>
                <a href="renew.php" class="btn btn-custom">Renew</a>
                <a href="seeHolds.php" class="btn btn-custom">Holds</a>
                <a href="seeOverdues.php" class="btn btn-custom">Overdues</a>
            </center>
        </div>
        <center>
            <div class="table-header">
                <h2><i>Check Out With Hold</i></h2>
            </div>
            <div>
                <a href="checkout.php" class="btn btn-custom">Check Out Without Hold</a>
            </div>
        </center>
        <center>
            <div class="form">
                <form action="holdcheckout.php" method="post">
                    <div class="row" style="margin:30px;">
                        <div style="padding-right:0;" class="col-md-10"><input type="text" class="form-control form-custom form-control-sm" placeholder=" Search by patron id or title" name="title"></div>
                        <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                        <div style="padding-left:0;" class="col-md-1"><a href="checkout.php" class="btn btn-custom btn-sm">All Books</a></div>
                    </div>
                </form>
            </div>
        </center>
    </div>
    <div class="container-fluid">
            <?php
            $ssql = "SELECT c.BookId, b.title FROM LMS.hold AS c INNER JOIN LMS.book AS b ON c.BookId = b.bookid";

            $rresult = $conn->query($ssql);
            $rrowcount = mysqli_num_rows($rresult);
            if (!($rrowcount)) {
                echo "<br><center><h5>There are no holds available</h5></center>";
            }else{
            ?>
        <div class="table-content table-responsive-md shadow-lg">

            <table class="table table-striped table-hover" id="tables">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Patron Id</th>
                        <th>ISBN</th>
                        <th>Type</th>
                        <th>Condition</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>


                    <?php
                    if (isset($_POST['submit'])) {
                        $search = $_POST['title'];
                        $sql1 = "SELECT b.BookId, b.Title, b.ISBN, b.Type, b.ConditionOfBook, h.PatronId
                                            FROM LMS.book AS b
                                            INNER JOIN LMS.hold AS h ON b.BookId = h.BookId where h.PatronId='$search' or b.Title like '%$search%'";

                        $result = $conn->query($sql1);
                        $rowcount = mysqli_num_rows($result);

                        while ($row = $result->fetch_assoc()) {
                            $bookId = $row['BookId'];
                            $PatronId = $row['PatronId'];
                            $Title = $row['Title'];
                            $ISBN = $row['ISBN'];
                            $Type = $row['Type'];
                            $Condition = $row['ConditionOfBook'];

                            if (!($rowcount)) {
                                echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
                            } else {
                    ?>
                                <tr>
                                    <td><?php echo $Title ?></td>
                                    <td><?php echo $PatronId ?></td>
                                    <td><?php echo $ISBN ?></td>
                                    <td><?php echo $Type ?></td>
                                    <td><?php echo $Condition ?></td>

                                    <td>
                                        <center>
                                            <a href="acceptHoldcheckout.php?id1=<?php echo $bookId; ?>&id2=<?php echo $PatronId; ?>" class="btn btn-custom btn-sm">Check Out</a>

                                        </center>
                                    </td>

                                <?php }
                        }
                    }

                    ////////////////////////////////////here
                    else {
                        $sql1 = "SELECT b.BookId, b.Title, b.ISBN, b.Type, b.ConditionOfBook, h.PatronId
                                        FROM LMS.book AS b
                                        INNER JOIN LMS.hold AS h ON b.BookId = h.BookId";

                        $result = $conn->query($sql1);
                        $rowcount = mysqli_num_rows($result);
                        while ($row = $result->fetch_assoc()) {
                            $bookId = $row['BookId'];
                            $PatronId = $row['PatronId'];
                            $Title = $row['Title'];
                            $ISBN = $row['ISBN'];
                            $Type = $row['Type'];
                            $Condition = $row['ConditionOfBook'];

                            if (!($rowcount)) {

                                echo "<br><center><h2><b><i>There Are No Holds Available</i></b></h2></center>";
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $Title ?></td>
                                    <td><?php echo $PatronId ?></td>
                                    <td><?php echo $ISBN ?></td>
                                    <td><?php echo $Type ?></td>
                                    <td><?php echo $Condition ?></td>

                                    <td>
                                        <center>
                                            <a href="acceptHoldcheckout.php?id1=<?php echo $bookId; ?>&id2=<?php echo $PatronId; ?>" class="btn btn-custom btn-sm">Check Out</a>

                                        </center>
                                    </td>
                                </tr>
                    <?php }
                        }
                    } }?>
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