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

// $roll=$_SESSION['RollNo'];   notetofuturehawi the patron id
$BookId=$_GET['id1'];
$PatronId=$_SESSION['PatronId'];
$sql="insert into LMS.hold (BookId,PatronId,HoldDate) values ('$BookId','$PatronId', curtime())";

if($conn->query($sql) === TRUE)
{
    $sql3="update LMS.book set Availability=Availability-1 where BookId='$BookId'";
 $result=$conn->query($sql3);
echo "<script>alert('Hold Placed Successfully.');</script>";

$page = $_GET['page'];
if($page=="booklist"){ 
    header( "Refresh:0.01; url=bookList.php", true, 303);
     } else if($page=="ph"){ 
        header( "Refresh:0.01; url=placehold.php", true, 303);
    } else{ 
        header( "Refresh:0.01; url=HomePage.php", true, 303);
    } 

}
else
{
	echo "<script>alert('There seems to be something wrong. Try again.');</script>";
    header( "Refresh:0.01; url=placehold.php", true, 303);

}


}
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
}

?>