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
?>
    <?php
    if (isset($_POST['submit'])) {
        $Librarianid = $_GET['id'];
        $FirstName = $_POST['firstname'];
        $LastName = $_POST['lastname'];
        $newemail = $_POST['email'];
        $Contact = $_POST['contact'];

        $Librarianid = $_GET['id'];
        $sql = "select * from LMS.Librarian where Librarianid='$Librarianid'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $LibrarianId = $row['LibrarianId'];
        $firstname = $row['FirstName'];
        $lastname = $row['LastName'];
        $email = $row['Email'];
        $contact = $row['Contact'];



        $sql2 = "select Email from LMS.Librarian where Email='$newemail'";
        $result2 = $conn->query($sql2);
        $row2 = $result2->fetch_assoc();
        if ($row2 && ($row2['Email'] != $email)) {
            echo "<script>alert('This email address is already registered.');</script>";
        } else {


            $sql1 = "update LMS.Librarian set FirstName='$FirstName', LastName='$LastName', Email='$newemail', Contact='$Contact' where LibrarianId='$Librarianid'";

            if ($conn->query($sql1) === TRUE) {
                echo "<script>alert('Librarian Detail Edited Successfully');</script>";
                header("Refresh:0.01; url=editLibrarianDetails.php", true, 303);
                exit;
            } else { 
                echo "<script>alert('There seems to be something wrong. Try again.');</script>";
                header("Refresh:0.01; url=editLibrarianDetails.php", true, 303);
                exit;
            }
        }
    }
    ?>
    <?php }
    else {
        echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
        } ?>