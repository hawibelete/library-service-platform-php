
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
    <title>See All Patrons</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link type="text/css" href="css/Managerstyles.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
        rel='stylesheet'>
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
                <a class="nav-link text-dark" href="seeAllPatrons.php">See All Patrons<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
    </nav>


    <div class="container">
        <div class="menuu">
            <center>
                <a href="bookList.php" class="btn btn-custom">List Of All Items</a>
                <a href="seeAllPatrons.php" class="btn btn-custom">List Of All Patrons</a>
                <a href="seeAllLibrarians.php" class="btn btn-custom">List Of All Librarians</a>
            </center>
        </div>
        <center>
            <div class="table-header">
                <h3><i>List Of All Patrons</i></h3>
            </div><br>
                <div>
                    <?php $sql1 = "SELECT COUNT(*) AS TotalPatrons FROM lms.patron;";
                    $result1 = $conn->query($sql1);
                    while ($row1 = $result1->fetch_assoc()) {
                        $TotalLibrarians = $row1['TotalPatrons'];
                    }
                    ?>
                    <h5> There are a total of<?php echo " " . "$TotalLibrarians" . " "; ?>patrons in the system </hs>
                </div><br>
            <form action="seeAllPatrons.php" method="post">
                <div class="row" style="margin-top:10px;">
                    <div style="padding-right:0;" class="col-md-10"><input type="text" class="form-control form-custom form-control-sm" placeholder="Search by Patron Id or Name" name="title"></div>
                    <div style="padding-left:0;" class="col-md-1"><button class="btn btn-custom btn-sm" type="submit" name="submit" id="placeHoldSearchResult">Search</button></div>
                    <div style="padding-left:0;" class="col-md-1"><a href="seeAllPatrons.php" class="btn btn-custom btn-sm">All Patrons</a></div>
                </div>
            </form>
        </center>
    </div>
    <div class="container-fluid">
        <div class="table-content table-responsive-md shadow-lg">
            <table class="table table-striped table-hover" id="tables">

                <thead>
                    <tr>
                        <th>Patron Id</th>
                        <th>Patron Name</th>
                        <th>Username</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>

                    <?php

                    if (isset($_POST['submit'])) {


                        $search = $_POST['title'];
                        $sql2 = "select * from LMS.Patron where PatronId='$search' or FirstName like '%$search%'";
                        $result2 = $conn->query($sql2);
                        while ($row = $result2->fetch_assoc()) {
                            $PatronId = $row['PatronId'];
                            $FirstName = $row['FirstName'];
                            $LastName = $row['LastName'];
                            $UserName = $row['UserName'];
                            $Email = $row['Email'];
                    ?>

                            <tr>
                                <td><?php echo $PatronId ?></td>
                                <td><?php echo $FirstName . " " . $LastName ?></td>
                                <td><?php echo $UserName ?></td>
                                <td><?php echo $Email ?></td>
                            </tr>

                        <?php  }
                    } else {


                        $sql = "select PatronId,FirstName,LastName,UserName,Email from LMS.Patron";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            $PatronId = $row['PatronId'];
                            $FirstName = $row['FirstName'];
                            $LastName = $row['LastName'];
                            $UserName = $row['UserName'];
                            $Email = $row['Email'];

                        ?>

                            <tr>
                                <td><?php echo $PatronId ?></td>
                                <td><?php echo $FirstName . " " . $LastName ?></td>
                                <td><?php echo $UserName ?></td>
                                <td><?php echo $Email ?></td>

                            </tr>
                    <?php }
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