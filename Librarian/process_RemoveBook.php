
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

//notetofuturehawi check if the patron is in the check out without return date or hold table
$BookId=$_GET['id1'];
  
$sql1="DELETE FROM LMS.checkout WHERE BookId = '$BookId' and DateReturned IS NOT NULL";
$sql2 = "DELETE FROM LMS.checkin WHERE BookId = '$BookId'";
$sql3 = "DELETE FROM LMS.category WHERE BookId = '$BookId'";
$sql11 = "DELETE FROM LMS.genre WHERE BookId = '$BookId'";
$sql4 = "DELETE FROM LMS.author WHERE BookId = '$BookId'";
$conn->query($sql1);
$conn->query($sql2);
$conn->query($sql3);
$conn->query($sql4);
$conn->query($sql11);


$sql5 = "DELETE FROM LMS.book WHERE BookId = '$BookId'";
    if($conn->query($sql5)){
        echo "<script>alert('Book Removed Successfully');</script>";
        header( "Refresh:0.01; url=removeBook.php", true, 303);
    }
    else
    {
        echo "<script>alert('There seems to be something wrong. Try again.');</script>";
        header( "Refresh:1; url=removeBook.php", true, 303);
    }



?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>