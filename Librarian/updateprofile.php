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
if (isset($_POST['submit'])) {
    $LibrarianId = $_SESSION['LibrarianId'];
    $FirstName = $_POST['firstname'];
    $LastName = $_POST['lastname'];
    $email = $_POST['oldemail'];
    $newemail = $_POST['email'];
    $Contact = $_POST['contact'];
    $username = $_POST['oldusername'];
    $newusername = $_POST['username'];

    $sql1 = "select UserName from LMS.Librarian where UserName='$newusername'";
    $sql2 = "select Email from LMS.Librarian where Email='$newemail'";
    $result1 = $conn->query($sql1);
    $row1 = $result1->fetch_assoc();

    $result2 = $conn->query($sql2);
    $row2 = $result2->fetch_assoc();
    if ($row2 && ($row2['Email'] != $email)) {
        echo "<script>alert('This email address is already registered.');</script>";
    }else if($row1 && ($row1['UserName'] != $username)) {

    } else {


        $sql1 = "update LMS.Librarian set FirstName='$FirstName', LastName='$LastName', Email='$newemail', Contact='$Contact', UserName='$newusername' where LibrarianId='$LibrarianId'";

        if ($conn->query($sql1) === TRUE) {
            echo "<script>alert('Profile Updated Successfully');</script>";
            header("Refresh:0.01; url=profile.php", true, 303);
        } else { //echo $conn->error;
            echo "<script>alert('There seems to be something wrong. Try again.');</script>";
            header("Refresh:0.01; url=profile.php", true, 303);
        }
    }
}

} else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>