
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

$LibrarianId=$_GET['id2'];
  
$sql1="UPDATE LMS.checkout SET LibrarianId = NULL WHERE LibrarianId = '$LibrarianId'";
$sql2 = "UPDATE LMS.checkin SET LibrarianId = NULL WHERE LibrarianId = '$LibrarianId'";
    $sql3 = "DELETE FROM LMS.librarian WHERE LibrarianId = '$LibrarianId'";
   
$conn->query($sql1);
$conn->query($sql2);
$conn->query($sql3);
    if($conn->query($sql3)){
        echo "<script>alert('Librarian Removed Successfully');</script>";
        header( "Refresh:0.01; url=removeLibrarian.php", true, 303);
    }
    else
    {
        echo "<script>alert('There seems to be something wrong. Try again.');</script>";
        header( "Refresh:1; url=removeLibrarian.php", true, 303);

    }



?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>