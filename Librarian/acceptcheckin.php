
<?php 
session_start();
if (isset($_SESSION['LibrarianId']) && !empty($_SESSION['LibrarianId'])) {
    ?>
       

<?php
$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";
$conn = mysqli_connect($dbservername, $dbusername, $dbpassword);
if (!$conn) {
    echo "Connected unsuccessfully";
    die("Connection failed: " . mysqli_connect_error());
}

$bookid=$_POST['bookId'];
$PatronId=$_POST['patronId'];
$Condition=$_POST['condition'];
$latefee=$_POST['latefee'];
$LibrarianId=$_SESSION['LibrarianId'];



$sql1="insert into LMS.checkin (BookId,PatronId,checkindate,LibrarianId,conditionOfBook,latefee) values ('$bookid','$PatronId',curdate(),'$LibrarianId','$Condition','$latefee')";
 
if($conn->query($sql1) === TRUE)
{$sql3="update LMS.book set Availability=Availability+1,conditionOfBook='$Condition' where BookId='$bookid'";
 $conn->query($sql3);
 $sql5="update LMS.checkout set datereturned=CURDATE() where BookId='$bookid'";
 $conn->query($sql5);
echo "<script>alert('Book Checked In Successfully');</script>";
header( "Refresh:0.01; url=checkin.php", true, 303);
}
else
{
	echo "<script>alert('There seems to be something wrong. Try again.');</script>";
    header( "Refresh:1; url=checkin.php", true, 303);

}

?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>