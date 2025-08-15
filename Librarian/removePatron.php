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
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Remove Patron</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
            rel='stylesheet'>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">

            <a class="navbar-brand text-dark" href="#">LMS</a>

            <ul class="navbar-nav mr-auto d-flex flex-row">

                <li class="nav-item">
                    <a class="nav-link text-dark" href="librarianHomepage.php">Home</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="patron.php">Patron</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="removePatron.php">Remove Patron<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
            <a class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
        </nav>


        <div class="container">
            <div class="menuu">
                <center>
                    <a href="addPatron.php" class="btn btn-custom">Add New Patron</a>
                    <a href="removePatron.php" class="btn btn-custom">Remove Patron</a>
                    <a href="patronlist.php" class="btn btn-custom">See List Of All Patrons</a>
                </center>
            </div>
            <center>
                <div class="table-header">
                    <h2><i>Remove Patron</i></h2>
                </div>
                <form class="form-horizontal row-fluid" action="removePatron.php" method="post">
                    <div class="row" style="margin-top:30px; width:70%">
                        <div style="padding-right:0;" class="col-md-10"><input type="text" class="form-control form-custom form-control-sm" placeholder="Search by Patron id and Name" name="title"></div>
                        <div style="padding-left:0;" class="col-md-1"><button class="btn  btn-custom btn-sm" type="submit" name="submit">Search</button></div>
                        <div style="padding-left:0;" class="col-md-1"><a href="removePatron.php" class="btn  btn-custom btn-sm">All Patrons</a></div>
                    </div>
                </form>
            </center>
        </div>
        <div class="container-fluid">
            <div class="table-content table-responsive-md shadow-lg">

                <table class="table table-striped table-hover" id="tables">
                    <thead>
                        <tr>
                            <th>Patron Id</th>
                            <th>Patron Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        ////////////////////////////////////////////***********************************************//////////////////////////////////////////////////////
                        if (isset($_POST['submit'])) {

                            $search = $_POST['title'];

                            $sql = "select * from LMS.Patron where PatronId='$search' or FirstName like '%$search%'";
                            $result = $conn->query($sql);
                            while ($row = $result->fetch_assoc()) {
                                $PatronId = $row['PatronId'];
                                $FirstName = $row['FirstName'];
                                $LastName = $row['LastName'];
                                $Username = $row['UserName'];
                                $Email = $row['Email'];


                        ?>

                                <tr>
                                    <td><?php echo $PatronId ?></td>
                                    <td><?php echo $FirstName . " " . $LastName ?></td>
                                    <td><?php echo $Username ?></td>
                                    <td><?php echo $Email ?></td>

                                    <td>
                                        <center>
                                            <?php

                                            $sql3 = "select PatronId from lms.checkout where PatronId='$PatronId' and DateReturned IS NULL";
                                            $result3 = $conn->query($sql3);
                                            if (!($result3->fetch_assoc())) {
                                            ?>
                                                <a href="processRemovePatron.php?id2=<?php echo $PatronId; ?>" class="btn btn-custom btn-sm">Remove</a>
                                            <?php  } else {
                                            ?> BORROWED <?php
                                                    }  ?>

                                        </center>
                                    </td>
                                </tr>
                            <?php }
                        } else {
                            $sql = "select * from LMS.Patron";
                            $result = $conn->query($sql);
                            while ($row = $result->fetch_assoc()) {
                                $PatronId = $row['PatronId'];
                                $FirstName = $row['FirstName'];
                                $LastName = $row['LastName'];
                                $Username = $row['UserName'];
                                $Email = $row['Email'];




                                /////////////////////////////////////////get librarian id using session

                            ?>

                                <tr>
                                    <td><?php echo $PatronId ?></td>
                                    <td><?php echo $FirstName . " " . $LastName ?></td>
                                    <td><?php echo $Username ?></td>
                                    <td><?php echo $Email ?></td>

                                    <td>
                                        <center>
                                            <?php

                                            $sql3 = "select PatronId from lms.checkout where PatronId='$PatronId' and DateReturned IS NULL";
                                            $result3 = $conn->query($sql3);
                                            if (!($result3->fetch_assoc())) {
                                            ?>
                                                <a href="processRemovePatron.php?id2=<?php echo $PatronId; ?>" class="btn btn-custom btn-sm">Remove</a>
                                            <?php  } else {
                                            ?> BORROWED <?php
                                                    }  ?>

                                        </center>
                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>

                </table>
            </div>
        </div>



        <div class="footer">
            <div class="container">
                <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
            </div>
        </div>


    </body>

    </html>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>