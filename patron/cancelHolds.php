<?php
session_start();
if (isset($_SESSION['PatronId']) && !empty($_SESSION['PatronId'])) {

    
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

$PatronId=$_SESSION['PatronId'];
$BookId=$_GET['id1'];
$sql="delete from LMS.hold where PatronId='$PatronId'";

if($conn->query($sql) === TRUE)
{
    $sql3="update LMS.book set Availability=Availability+1 where BookId='$BookId'";
 $result=$conn->query($sql3);
echo "<script>alert('Hold Canceled Successfully.');</script>";
header( "Refresh:0.01; url=seeHolds.php", true, 303);
}
else
{
	echo "<script>alert('There seems to be something wrong. Try again later..');</script>";
    header( "Refresh:0.01; url=seeHolds.php", true, 303);

}

}
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
}


?>