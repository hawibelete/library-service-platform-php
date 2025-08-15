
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
    <title>Edit Details</title>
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
                <a class="nav-link text-dark" href="adminHomepage.php">Home</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item">
                <a class="nav-link text-dark" href="Librarian.php">Librarians</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item">
                <a class="nav-link text-dark" href="editLibrarianDetails.php">Edit Librarians Details</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item active">
                <a class="nav-link text-dark" href="process_editLibrarianDetails.php">Edit Details<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
    </nav>


    <div class="container">
        <div>
            <div class="content mx-auto" style="background-color: #e5e4e0">
                <div class="mx-auto" style="text-align:center;">
                    <h2 style="font-weight: 800;color: #f84e03; margin-bottom:0">Edit Librarian Details</h2>
                </div>
                <div class="content-body">

                    <?php
                    $Librarianid = $_GET['id'];
                    $sql = "select * from LMS.Librarian where Librarianid='$Librarianid'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
                    $LibrarianId = $row['LibrarianId'];
                    $firstname = $row['FirstName'];
                    $lastname = $row['LastName'];
                    $email = $row['Email'];
                    $contact = $row['Contact'];


                    ?> 

                    <br>
                    <form class="form-horizontal row-fluid" action="accept_editLibrarianDetails.php?id=<?php echo $Librarianid ?>" method="post">


                        <div class="form-group">
                            <b>
                                <label class="control-label" for="firstname">First Name:</label></b>
                            <div>
                                <input type="text" id="firstname" name="firstname" class="form-control" value="<?php echo $firstname ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <b>
                                <label class="control-label" for="lastname">Last Name:</label></b>
                            <div>
                                <input type="text" id="lastname" name="lastname"class="form-control" value="<?php echo $lastname ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <b>
                                <label class="control-label" for="email">Email:</label></b>
                            <div>
                                <input type="email" id="email" name="email"class="form-control" value="<?php echo $email ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <b>
                                <label class="control-label" for="contact">Contact:</label></b>
                            <div>
                                <input type="tel" id="contact" name="contact"class="form-control" value="<?php echo $contact ?>">
                            </div>
                        </div>

                        <div class="mx-auto" style="width:70px; margin-top:30px">
                            <div>
                                <button type="submit" name="submit" class="btn btn-custom">Update Details</button>
                            </div>
                        </div>
                        

                    </form>
                </div>
            </div>
        </div>

        <!--/.span9-->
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