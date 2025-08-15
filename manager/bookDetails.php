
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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link type="text/css" href="css/Managerstyles.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
        rel='stylesheet'>
</head>

<body>

    <div class="container">
        <div class="content mx-auto" style="background-color: #e5e4e0">

                <div class="book-card mx-auto">
            <div class="mx-auto" style="text-align:center;">
                    <h2 style="font-weight: 800;color: #f84e03; margin-bottom:0">Book Details</h2>
            </div>
            <br>
            <div class="content-body">
                    <br>
                    <?php
                    $x = $_GET['id1'];
                    $sql = "select * from LMS.book where BookId='$x'";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();

                    $title = $row['Title'];
                    $ISBN = $row['ISBN'];
                    $publisher = $row['Publisher'];
                    $year = $row['PublicationYear'];
                    $edition = $row['Edition'];
                    $copies = $row['Copies'];
                    $availability = $row['Availability'];
                    $condition = $row['ConditionOfBook'];
                    $location = $row['Location'];
                    $callno = $row['CallNumber'];
                    $description = $row['Description'];
                    $Type = $row['Type'];

                    $sql2 = "select * from LMS.author where BookId='$x' and FirstName IS NOT NULL";
                    $result2 = $conn->query($sql2);

                    $sql3 = "select * from LMS.category where BookId='$x' and CategoryName IS NOT NULL";
                    $result3 = $conn->query($sql3);
                    ?>

                    <h4 style="margin-bottom: 2rem;"><?php echo $title; ?></h4>
                    <p> Author(s):
                    <?php
                    while ($row2 = $result2->fetch_assoc()) {
                    ?>  <?php echo $row2['FirstName'] . " " . $row2['LastName']; ?> </p> <?php
                                                                                        }
                                                                                            ?>

                    <p> Call Number: <?php echo $callno; ?></p>
                    <p> ISBN: <?php echo $ISBN; ?></p>
                    <p> Type: <?php echo $Type; ?></p>
                    <p> Publisher: <?php echo $publisher; ?></p>
                    <p> Year: <?php echo $year; ?></p>
                    <p> Edition: <?php echo $edition; ?></p>
                    <p> Copies: <?php echo $copies; ?></p>
                    <p> Availability: <?php echo $availability . " copies available";  ?></p>
                    <p> Category:
                    <?php
                    while ($row3 = $result3->fetch_assoc()) {
                    ?> <?php echo $row3['CategoryName'] . ","; ?> <?php
                                                                    }
                                                                        ?></p> 
                    <p> Condition: <?php echo $condition; ?></p>
                    <p> Location: <?php echo $location; ?></p>
                    <p> Description: <?php echo $description; ?></p>


                    <?PHP
                    $page = $_GET['page'];
                    ?>
                    <div class="mx-auto" style="width:70px; margin-top:30px">
                        <div>
                            <?php if($page=="booklist") {?>
                            <a href="bookList.php" class="btn btn-custom">Go Back</a>
                            <?php } else if($page=="mcb"){ ?>
                            <a href="mostCirculatedBooks.php" class="btn btn-custom">Go Back</a>
                            <?php } else{ ?>
                            <a href="newlyAcquiredBooks.php" class="btn btn-custom">Go Back</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div class="footer">
        <div class="container">
            <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
        </div>
    </div>



</body>

</html>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>