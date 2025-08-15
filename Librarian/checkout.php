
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
  <title>Check Out</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
  <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
    rel='stylesheet'>
  <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">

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
        <a class="nav-link text-dark" href="checkout.php">Check Out <span class="sr-only"> (current)</span></a>
      </li>
    </ul>
    <a  class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
  </nav>


  <div class="container">
    <div class="menuu">
      <center>
        <a href="checkout.php" class="selected btn btn-custom">Check Out</a>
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
        <h2><i>Check Out Requests</i></h2>
      </div>
      <div>
        <a href="holdcheckout.php" class="btn btn-custom">Check Out For Holds</a>
      </div>
      <div class="form">
        <form action="checkout.php" method="post">
          <div class="row" style="margin:30px;">
            <div style="padding-right:0;" class="col-md-10"><input type="text" class="form-control form-custom form-control-sm" placeholder=" Search by book id or title" name="title"></div>
            <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
            <div style="padding-left:0;" class="col-md-1"><a href="checkout.php" class="btn btn-custom btn-sm">All Books</a></div>
          </div>
        </form>
      </div>
    </center>
  </div>
  <div class="container-fluid">
    <div class="table-content table-responsive-md shadow-lg">
      <div>
        <table class="table table-striped table-hover" id="tables">
          <thead>
            <tr>
              <th>Book Title</th>
              <th>ISBN</th>
              <th>Type</th>
              <th>Condition</th>
              <th>Availability</th>
              <th></th>
            </tr>
          </thead>
          <tbody>

            <?php
            if (isset($_POST['submit'])) {


              $search = $_POST['title'];
              $sql2 = "select BookId,Title,ISBN,Type,ConditionOfBook,Availability from lms.book where Type='circulation' and (BookId='$search' or Title like '%$search%')";
              $result2 = $conn->query($sql2);
              $rowcount = mysqli_num_rows($result2);

              while ($row = $result2->fetch_assoc()) {
                $bookId = $row['BookId'];
                $bookTitle = $row['Title'];
                $ISBN = $row['ISBN'];
                $Type = $row['Type'];
                $Condition = $row['ConditionOfBook'];
                $Availability = $row['Availability'];

                if ($Availability > 0) {
                  $Avail = "Available";
                } else {
                  $Avail = "Not Available";
                }

                if (!($rowcount)) {
                  echo "<br><center><h2><b><i>No Results</i></b></h2></center>";
                  break;
                } else {
            ?>
                  <tr>
                    <td><?php echo $bookTitle ?></td>
                    <td><?php echo $ISBN ?></td>
                    <td><?php echo $Type ?></td>
                    <td><?php echo $Condition ?></td>
                    <td>
                    <h6><?php if ($Availability > 0)
                          echo "<font color=\"green\">AVAILABLE</font>";
                        else
                          echo "<font color=\"red\">NOT AVAILABLE</font>";
                        ?></h6>  
                    </td>

                    <td>
                      <center>
                        <?php
                        if ($Availability > 0) {
                        ?>
                          <a href="promptPatronId.php?id1=<?php echo $bookId; ?>&c=<?php echo $Condition; ?>" class="btn btn-custom btn-sm">Check Out</a>
                        <?php    }  ?>

                      </center>
                    </td>
                  </tr>

                <?php  }
              }
            } else {
              $sql1 = "select BookId,Title,ISBN,Type,ConditionOfBook,Availability from lms.book where Type='circulation'";

              $result = $conn->query($sql1);
              while ($row = $result->fetch_assoc()) {
                $bookId = $row['BookId'];
                $bookTitle = $row['Title'];
                $ISBN = $row['ISBN'];
                $Type = $row['Type'];
                $Condition = $row['ConditionOfBook'];
                $Availability = $row['Availability'];

                ?>


                <tr>
                  <td><?php echo $bookTitle ?></td>
                  <td><?php echo $ISBN ?></td>
                  <td><?php echo $Type ?></td>
                  <td><?php echo $Condition ?></td>
                  <td>
                    <h6><?php if ($Availability > 0)
                          echo "<font color=\"green\">AVAILABLE</font>";
                        else
                          echo "<font color=\"red\">NOT AVAILABLE</font>";
                        ?></h6>
                  </td>
                  <td>
                    <center>
                      <?php
                      if ($Availability > 0) {
                      ?>
                        <a href="promptPatronId.php?id1=<?php echo $bookId; ?>&c=<?php echo $Condition; ?>" class="btn btn-custom btn-sm">Check Out</a>
                      <?php    }  ?>

                    </center>
                  </td>
                </tr>
            <?php }
            } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div> <!-- container -->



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