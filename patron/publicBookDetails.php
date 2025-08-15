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
    <title>LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link type="text/css" href="css/homepage.css" rel="stylesheet">
    <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
</head>

<body>
    <div class="navvbarr">
        <nav class="navbar bg-transparent navbar-expand-lg">

            <a class="navbar-brand" href="publicHomePage.php">LMS</a>

            <ul class="navbar-nav mr-auto d-flex flex-row">
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="publicHomePage.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-dark" href="publicHomePage.php#services">Services</a>
                    <ul class="sub-menu">
                        <li><a class="nav-link text-dark" href="publicBookList.php">See all books</a></li>
                    </ul>

                </li>


                <li class="nav-item">
                    <a class="nav-link text-dark" href="publicHomePage.php#aboutus">About Us</a>
                </li>

            </ul>
            <form class="form-inline d-flex flex-row-reverse" action="publicBookList.php" method="post">
                <a class="form-inline d-flex flex-row-reverse mr-4 text-dark" href="../login.php" class="btn btn-custom">Log In</a>
                <button class="btn btn btn-outline-dark text-dark btn-sm" type="submit" name="submit">Search</button>
                <input class="form-control form-control-sm mr-sm-2  border border-dark bg-transparent text-dark" name="title" type="text" placeholder="Search for a book">
            </form>
            </a>
        </nav>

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
                        $x = $_GET['id'];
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
                            ?> <?php echo $row2['FirstName'] . " " . $row2['LastName']; ?> </p> <?php
                                                                                    }
                                                                                        ?>

                    <p> Call Number: <?php echo $callno; ?></p>
                    <p> ISBN: <?php echo $ISBN; ?></p>
                    <p> Type: <?php echo $Type; ?></p>
                    <p> Publisher: <?php echo $publisher; ?></p>
                    <p> Year: <?php echo $year; ?></p>
                    <p> Edition: <?php echo $edition; ?></p>
                    <p> Copies: <?php echo $copies; ?></p>
                    <p> Availability: <?php echo $availability . " copies available"; ?></p>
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
                    ?>
                    </div>
                </div>
            </div>

        </div>

        <footer class="footer-custom text-white text-start" style="background-color: #23242a;">
            <div class="container-fluid p-4">
                <div class="row mt-4">
                    <div class="col-lg-4 mb-4">
                        <h5 class="text-uppercase mb-4">About the Library</h5>
                        <hr style="border-top: 1px solid #ffffff">
                        <p>
                            Our mission is to link readers with engaging narratives, offer a welcoming environment for exploration, and cultivate a passion for continuous learning.
                        </p>
                        <p class="mt-2">
                            This library is open to the public and offers free book borrowing services.
                        </p>
                    </div>
                    <div class="col-lg-2 offset-lg-1 mb-4">
                        <h5 class="text-uppercase mb-4">Location</h5>
                        <hr style="border-top: 1px solid #ffffff;">
                        <ul class="list-unstyled">
                            <li>
                                <p class="text-white mt-4">Addis Ababa</p>
                            </li>
                            <li>
                                <p class="text-white mt-3">Churchil Street</p>
                            </li>
                            <li>
                                <p class="text-white mt-3">near Churchil hotel</p>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 offset-lg-1 mb-4">
                        <h5 class="text-uppercase mb-4">Operating Hours</h5>

                        <table class="table text-center text-white">
                            <tbody class="font-weight-normal">
                                <tr>
                                    <td>Mon - Fri:</td>
                                    <td>9am - 2am</td>
                                </tr>
                                <tr>
                                    <td>Sat - Sun:</td>
                                    <td>9am - 12am</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
                <b class="copyright text-white">&copy; 2024 XXXXXX Library </b>All rights reserved.
            </div>
        </footer>



</body>

</html>