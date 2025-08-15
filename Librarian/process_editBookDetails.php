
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
    <title>Edit Book Details</title>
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
                <a class="nav-link text-dark" href="circulation.php">Books</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item">
                <a class="nav-link text-dark" href="editBookDetails.php">Edit Book Details</a>
            </li>
            <span class="navbar-text">
                >
            </span>
            <li class="nav-item active">
                <a class="nav-link text-dark" href="accepteditBookDetails.php">Edit Details<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a  class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
    </nav>
    <div class="container">
        <div>
            <div class="content mx-auto" style="background-color: #e5e4e0">
                <div class="mx-auto" style="text-align:center;">
                    <h2 style="font-weight: 800;color: #f84e03; margin-bottom:0">Edit Book Details</h2>
                </div>
                <div class="content-body">

                    <?php
                    $bookid = $_GET['id'];
                    $sql = "select * from LMS.book where Bookid='$bookid'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();

                    $title = $row['Title'];
                    $ISBN = $row['ISBN'];
                    $publisher = $row['Publisher'];
                    $year = $row['PublicationYear'];
                    $edition = $row['Edition'];
                    $copies = $row['Copies'];
                    $condition = $row['ConditionOfBook'];
                    $location = $row['Location'];
                    $description = $row['Description'];
                    $callno = $row['CallNumber'];


                    ?>

                    <br>
                    <form action="accepteditBookDetails.php?id=<?php echo $bookid ?>" method="post">
                        <div class="form-group">

                            <label class="control-label" for="Title">Book Title:</label>
                            <div>
                                <input type="text" id="Title" name="Title" class="form-control" value="<?php echo $title ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="ISBN">ISBN:</label>
                            <div>
                                <input type="text" id="ISBN" name="ISBN" class="form-control" value="<?php echo $ISBN ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="Publisher">Publisher:</label>
                            <div>
                                <input type="text" id="Publisher" name="Publisher" class="form-control" value="<?php echo $publisher ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="Year">Publication Year:</label>
                            <div>
                                <input type="text" id="Year" name="Year" class="form-control" value="<?php echo $year ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="edition">Edition:</label>
                            <div>
                                <input type="text" id="edition" name="edition" class="form-control" value="<?php echo $edition ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="copies">Copies:</label>
                            <div>
                                <input type="text" id="copies" name="copies" class="form-control" value="<?php echo $copies ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="condition">Condition:</label>
                            <div>
                                <input type="text" id="condition" name="condition" class="form-control" value="<?php echo $condition ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="callno">Call Number:</label>
                            <div>
                                <input type="text" id="callno" name="callno" class="form-control" value="<?php echo $callno ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="location">Location in the library:</label>
                            <div>
                                <input type="text" id="location" name="location" class="form-control" value="<?php echo $location ?>">
                            </div>
                        </div>

                        <div class="form-group">

                            <label class="control-label" for="description">Description:</label>
                            <div>
                                <input type="text" id="description" name="description" class="form-control" value="<?php echo $description ?>">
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