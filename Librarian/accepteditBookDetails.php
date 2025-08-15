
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
?>
<?php
    if (isset($_POST['submit'])) {
        $bookid = $_GET['id'];
        $newTitle = $_POST['Title'];
        $newISBN = $_POST['ISBN'];
        $publisher = $_POST['Publisher'];
        $year = $_POST['Year'];
        $Edition = $_POST['edition'];
        $Copies = $_POST['copies'];
        $Condition = $_POST['condition'];
        $Location = $_POST['location'];
        $Description = $_POST['description'];
        $callno = $_POST['callno'];
// ***********************************************************

$bookid = $_GET['id'];
$sql = "select * from LMS.book where Bookid='$bookid'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$title = $row['Title'];
$ISBN = $row['ISBN'];
$publisher = $row['Publisher'];
$year = $row['PublicationYear'];
$edition = $row['Edition'];
$copies = $row['Copies'];
$condition = $row['ConditionOfBook'];
$location = $row['Location'];
$description = $row['Description'];
// ***********************************************************

        $length = strlen($newISBN);


        $sql1 = "select Title from lms.book where Title='$newTitle'";
        $sql2 = "select ISBN from lms.book where ISBN='$newISBN'";
        $result = $conn->query($sql1);
        $row = $result->fetch_assoc();
        $result2 = $conn->query($sql2);
        $row2 = $result2->fetch_assoc();
        if ($row && ($row['Title'] != $title)) {
            echo "<script>alert('This Title is already registered.');</script>";
        } else if ($row2 && ($row2['ISBN'] != $ISBN)) {
            echo "<script>alert('This ISBN is already registered.');</script>";
        } else if (!($length == 10) && !($length == 13)) {
            echo "<script>alert('This ISBN should be 10 or 13 digits long.');</script>";
        } else {
            try {
                $sql1 = "UPDATE LMS.book SET Title='$newTitle', ISBN='$newISBN', Publisher='$publisher', PublicationYear='$year', Edition='$Edition', Copies='$Copies', ConditionOfBook='$Condition', Location='$Location', Description='$Description', CallNumber='$callno' WHERE BookId='$bookid'";
            
                if ($conn->query($sql1) === TRUE) {
                    echo "<script>alert('Book Edited Successfully');</script>";
                    header("Refresh:1; url=editBookDetails.php", true, 303);
                } else {
                    throw new Exception("Error updating book details: " . $conn->error);
                }
            } catch (Exception $e) {
                echo "<script>alert('Something went wrong. Please try again later.');</script>";
                // Log the error or handle it as needed (e.g., send an email to the admin).
                header("Refresh:1; url=editBookDetails.php", true, 303);
            }
        }
    }
    ?>
    <?php }
    else {
        echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
        } ?>