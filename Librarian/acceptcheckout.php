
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
$LibrarianId=$_SESSION['LibrarianId'];

$sql1="select PatronId from lms.hold where PatronId='$PatronId'";
$result1 = $conn->query($sql1);

$sql2="select PatronId from lms.checkout where PatronId='$PatronId' and DateReturned IS NULL";
$result2 = $conn->query($sql2);

$sql3="select PatronId from lms.patron where PatronId='$PatronId'";
$result3 = $conn->query($sql3);
$rowcount=mysqli_num_rows($result3);

        if($row = $result1->fetch_assoc()) {
            header("Refresh:0.01; url=checkout.php", true, 303);
            echo "<script>alert(\"The patron already has a hold on a book! Can't borrow another one.\");</script>";
        } 
        else if ($row = $result2->fetch_assoc()) {
            header("Refresh:0.01; url=checkout.php", true, 303);
            echo "<script>alert(\"The patron already has borrowed a book! Can't borrow another one.\");</script>";
        }
        else if(!($rowcount)){
            header("Refresh:0.01; url=checkout.php", true, 303);
            echo "<script>alert(\"A patron with this ID doesn't exist.\");</script>";
        }
        else{

$currentDate = new DateTime();

$currentDate->modify('+10 days');

$dueDate = $currentDate->format('y-m-d');

$sql1="insert into LMS.checkout (BookId,PatronId,CheckoutDate,Duedate,LibrarianId,ConditionOfBook) values ('$bookid','$PatronId',CURDATE(),'$dueDate','$LibrarianId','$Condition')";

 
if($conn->query($sql1) === TRUE)
{$sql3="update LMS.book set Availability=Availability-1 where BookId='$bookid'";
 $result=$conn->query($sql3);
echo "<script>alert('Check Out Successfull');</script>";
header( "Refresh:0.01; url=checkout.php", true, 303);
}
else
{
	echo "<script>alert('There seems to be something wrong. Try again.');</script>";
    header( "Refresh:1; url=checkout.php", true, 303);

}
}



?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>