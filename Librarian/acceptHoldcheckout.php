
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
$bookid=$_GET['id1'];
$PatronId=$_GET['id2'];
   
$LibrarianId=$_SESSION['LibrarianId'];

$Condition="condition";

// $sql1="select PatronId,BookId from lms.hold where PatronId='$PatronId'";
//         $result1 = $conn->query($sql1);

//         $sql2="select PatronId from lms.checkout where PatronId='$PatronId' and DateReturned IS NULL";
//         $result2 = $conn->query($sql2);
//         $row1 = $result1->fetch_assoc();
//         if ($result1->fetch_assoc() && $row1['BookId'] != $bookid) {
//             header("Refresh:0.01; url=holdcheckout.php", true, 303);
//             echo "<script>alert(\"Looks like the patron already got a hold on a book! Can't borrow another one.\");</script>";
//         } 
//         else if ($row = $result2->fetch_assoc()) {
//             header("Refresh:0.01; url=holdcheckout.php", true, 303);
//             echo "<script>alert(\"Looks like the patron already has borrowed a book! Can't borrow another one.\");</script>";
//         } 
//         else{

$currentDate = new DateTime();

$currentDate->modify('+10 days');

$dueDate = $currentDate->format('y-m-d');

$sql1="insert into LMS.checkout (BookId,PatronId,CheckoutDate,Duedate,LibrarianId,ConditionOfBook) values ('$bookid','$PatronId',CURDATE(),'$dueDate','$LibrarianId','$Condition')";

 
if($conn->query($sql1) === TRUE)
{
$sql3="delete from LMS.hold where PatronId='$PatronId'";
$conn->query($sql3);
echo "<script>alert('Check Out Successfull');</script>";
header( "Refresh:0.01; url=holdcheckout.php", true, 303);
}
else
{
	echo "<script>alert('There seems to be something wrong. Try again.');</script>";
    header( "Refresh:1; url=holdcheckout.php", true, 303);

}

        // }


?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>