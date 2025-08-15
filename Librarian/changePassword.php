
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
    $oldpassword = $_POST['oldpassword'];
    $newpassword = $_POST['newpassword'];    
    $LibrarianId = $_SESSION['LibrarianId'];

    $sql = "SELECT * FROM lms.librarian WHERE LibrarianId = '$LibrarianId'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $storedHashedPassword = $row['Password'];

        if (password_verify($oldpassword, $storedHashedPassword)) {
            $hashedPassword = password_hash($newpassword, PASSWORD_DEFAULT);
            $sql2 = "UPDATE lms.librarian SET Password='$hashedPassword' WHERE LibrarianId = '$LibrarianId'";
            if (mysqli_query($conn, $sql2)) {
                echo '<script>alert("Password changed successfully"); window.location.href = "profile.php";</script>';
                header( "Refresh:1; url=profile.php", true, 303);
                exit;
            } else {
                echo '<script>alert("Something unexpected happened. Try again."); window.location.href = "profile.php";</script>';
                header( "Refresh:1; url=profile.php", true, 303);
                exit;
            }
        } else {
            echo '<script>alert("Incorrect Password"); window.location.href = "profile.php";</script>';
                header( "Refresh:1; url=profile.php", true, 303);
                exit;
        }
    } else {
        echo '<script>alert("Incorrect Username"); window.location.href = "profile.php";</script>';
        header( "Refresh:1; url=profile.php", true, 303);
        exit;
    }
}

?>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>