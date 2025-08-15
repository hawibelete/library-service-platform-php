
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

    $bookid = $_GET['id1'];
    $PatronId = $_GET['id2'];

    $sql = "select DueDate from lms.checkout where BookId='$bookid' and PatronId='$PatronId'";

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $DueDate = $row['DueDate'];
    $dueDate = new DateTime($DueDate);
    $dueDate->modify('+5 day');

    $dueDate = $dueDate->format('Y-m-d'); 

    $sql1 = "update lms.checkout set DueDate='$dueDate' where BookId='$bookid' and PatronId='$PatronId'";


    if ($conn->query($sql1) === TRUE) {
        echo "<script>alert('Renew Successfull');</script>";
        header("Refresh:0.01; url=renew.php", true, 303);
    } else {
        echo "<script>alert('There seems to be something wrong. Try again.');</script>";
        header("Refresh:1; url=renew.php", true, 303);
    }




?>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>