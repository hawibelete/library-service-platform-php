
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
    <title>Add Librarian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link type="text/css" href="css/Managerstyles.css" rel="stylesheet">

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
                <a class="nav-link text-dark" href="librarian.php">Librarian</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item active">
                <a class="nav-link text-dark" href="addLibrarian.php">Add Librarian<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        
        <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
    </nav>

    <div class="container">
        <div>
            <div class="menuu">
                <center>
                    <a href="addLibrarian.php" class="btn btn-custom">Add New Librarian</a>
                    <a href="removeLibrarian.php" class="btn btn-custom">Remove Librarian</a>
                    <a href="editLibrarianDetails.php" class="btn btn-custom">Edit librarian Details</a>
                </center>
            </div>
            <div class="content mx-auto" style="background-color: #e5e4e0">

                <div class="content-head" style="text-align:center;">
                    <i>
                        <h2>Add Librarian</h2>
                    </i>
                </div>
                <br>
                <div class="content-body">

                    <form action="addLIbrarian.php" method="post">
                        <div class="form-group">
                            <label class="control-label" for="firstname">
                                <h6><b>First Name*</b></h6>
                            </label>
                            <div>
                                <input type="text" id="firstname" name="firstname" placeholder="first name"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="lastname">
                                <h6><b>Last Name*</b></h6>
                            </label>
                            <div>
                                <input type="text" id="lastname" name="lastname" placeholder="last name"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="email">
                                <h6><b>Email*</b></h6>
                            </label>
                            <div>
                                <input type="email" id="email" name="email" placeholder="Email"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="contact">
                                <h6><b>Contact</b></h6>
                            </label>
                            <div>
                                <input type="tel" id="contact" name="contact" placeholder="Contact"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="username">
                                <h6><b>Username*</b></h6>
                            </label>
                            <div>
                                <input type="text" id="username" name="username" placeholder="Username"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="password">
                                <h6><b>Password*</b></h6>
                            </label>
                            <div>
                                <input type="password" id="password" name="password" placeholder="Password"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="mx-auto" style="width:100px; margin-top:30px">
                            <div>
                                <button type="submit" name="submit" class="btn btn-custom">Add Librarian</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!--/.content-->

        </div>
    </div>
    <!--/.container-->



    <div class="footer">
        <div class="container">
            <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
        </div>
    </div>

    <?php
    if (isset($_POST['submit'])) {

        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql1 = "select Email from LMS.Librarian where Email='$email'";
        $sql2 = "SELECT UserName FROM LMS.Librarian WHERE UserName = '$username'";
        $result2 = $conn->query($sql2);
        $row2 = $result2->fetch_assoc();
        $result = $conn->query($sql1);
        $row = $result->fetch_assoc();
        if ($row) {
            echo "<script>alert('This email address is already registered.');</script>";
        } else if ($row2) {
            echo "<script>alert('This Username is already taken.');</script>";
        } else {


            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql1 = "insert into LMS.librarian (firstname,lastname,email,contact,username,password) values ('$firstname','$lastname','$email','$contact','$username','$hashedPassword')";

            if ($conn->query($sql1) === TRUE) {

                echo "<script>alert('Librarian Added Successfully');</script>";
            } else { //echo $conn->error;

                echo "<script>alert('There seems to be something wrong. Try again.');</script>";
            }
        }
    }
    ?>



</body>

</html>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>