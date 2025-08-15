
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
    <title>Newly Registered Patrons</title>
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
                <a class="nav-link text-dark" href="reports.php">Reports</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item active">
                <a class="nav-link text-dark" href="newlyRegisteredPatrons.php">Newly Registered Patrons<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
    </nav>



    <div class="container">
        <div class="menuu">
            <center>
                <a href="mostCirculatedBooks.php" class="btn btn-custom">Most Circulated Items</a>
                <a href="newlyAcquiredBooks.php" class="btn btn-custom">Newly Acquired Items</a>
                <a href="newlyRegisteredPatrons.php" class="btn btn-custom">Newly Registered Patrons</a>
            </center>
        </div>
        <center>
            <div class="table-header">
                <h2><i>Newly Registered Patrons</i></h2>
            </div>
        </center>
    </div>
    <div class="container-fluid" style="min-height: 56vh">
        <div class="table-content table-responsive-md shadow-lg">
            <table class="table table-striped table-hover" id="tables">

                <thead>
                    <tr>
                        <th>Patron Id</th>
                        <th>Patron Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Date Added</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>


                    <?php
                    ////////////////////////////////////////////***********************************************//////////////////////////////////////////////////////
                    $sql = "select PatronId,FirstName,LastName,UserName,Email,DateAdded from LMS.Patron ORDER BY DateAdded DESC LIMIT 10";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        $PatronId = $row['PatronId'];
                        $FirstName = $row['FirstName'];
                        $LastName = $row['LastName'];
                        $UserName = $row['UserName'];
                        $Email = $row['Email'];
                        $Date = $row['DateAdded'];
                        /////////////////////////////////////////get librarian id using session

                    ?>

                        <tr>
                            <td><?php echo $PatronId ?></td>
                            <td><?php echo $FirstName . " " . $LastName ?></td>
                            <td><?php echo $UserName ?></td>
                            <td><?php echo $Email ?></td>
                            <td><?php echo $Date ?></td>

                        </tr>
                    <?php } ?>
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