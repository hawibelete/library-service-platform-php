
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

    $PatronId = $_GET['id2'];

    $sql1 = "DELETE FROM LMS.checkout WHERE PatronId = '$PatronId' and DateReturned IS NOT NULL";
    $sql2 = "DELETE FROM LMS.checkin WHERE PatronId = '$PatronId'";
    $sql3 = "DELETE FROM LMS.request WHERE PatronId = '$PatronId'";
    $conn->query($sql1);
    $conn->query($sql2);
    $conn->query($sql3);


    $sql = "select BookId from LMS.hold  WHERE PatronId = '$PatronId'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $BookId = $row['BookId'];
        $sql4 = "update LMS.book set Availability=Availability+1 where BookId='$BookId'";
        $conn->query($sql4);
    }

    $sql5 = "DELETE FROM LMS.hold WHERE PatronId = '$PatronId'";
    $conn->query($sql5);

    $sql6 = "DELETE FROM LMS.patron WHERE PatronId = '$PatronId'";
    if ($conn->query($sql6)) {
        echo "<script>alert('Patron Removed Successfully');</script>";
        header( "Refresh:0.01; url=removePatron.php", true, 303);
    } else {
        echo "<script>alert('There seems to be something wrong. Try again.');</script>";
        header( "Refresh:1; url=removePatron.php", true, 303);

    }



?>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>