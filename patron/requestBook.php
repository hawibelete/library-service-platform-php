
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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link type="text/css" href="css/homepage.css" rel="stylesheet">
    <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">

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


    <div class="container mb-5 mt-6">
        <div>
        <div class="content mx-auto mt-6" style="background-color: #e5e4e0">

                    <div class="content-head" style="text-align:center;" >
                    <i>
                        <h1>Request a Book</h1>
                    </i>
                    </div>
                    <br>
                    <div class="content-body">
                        
                <form action="requestBook.php" method="post">
                        <div class="form-group">
                            <label class="control-label" for="booktitle">
                                <h6><b>Book Title*</b></h6>
                            </label>
                            <div>
                                <input type="text" id="booktitle" name="booktitle" placeholder="Book Title"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="description">
                                <h6><b>Description</b></h6>
                            </label>
                            <div>
                            <textarea class="form-control" rows="5" id="description" name="description" placeholder="Description" ></textarea>
                            </div>
                        </div>
                        <div class="mx-auto" style="width:100px; margin-top:30px">
                            <div>
                                <button type="submit" name="submit" class="btn btn-custom">Request Book</button>
                            </div>
                        </div>
                    </form>
                    </div>
                </div><!--/.content-->
            </div>
            
        </div>
    <!--/.container-->




 
  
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

    <!--/.wrapper-->
    <script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
    <script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="scripts/flot/jquery.flot.js" type="text/javascript"></script>
    <script src="scripts/flot/jquery.flot.resize.js" type="text/javascript"></script>
    <script src="scripts/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="scripts/common.js" type="text/javascript"></script>
   
<?php
if(isset($_POST['submit']))
{
    //notetofuturehawi get the patron id
    $PatronId=$_SESSION['PatronId'];
    $booktitle=$_POST['booktitle'];
    $description=$_POST['description'];
    
    $sql = "select Title from LMS.book where Title='$booktitle'";
    $result = $conn->query($sql);
    if ($row = $result->fetch_assoc()) {
        echo "<script>alert('The book you requested already exist in the library');</script>";
    }else{
$sql1="insert into lms.request (PatronId,BookTitle,Description) values ('$PatronId','$booktitle','$description')";

if($conn->query($sql1) === TRUE){

echo "<script>alert('Success');</script>";
}
else
{//echo $conn->error;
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