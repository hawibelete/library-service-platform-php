<?php
session_start();
if (isset($_SESSION['PatronId']) && !empty($_SESSION['PatronId'])) {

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
        <title>Profile</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/homepage.css" rel="stylesheet">
        <link type="text/css" href="css/Patronstyles.css" rel="stylesheet">
    </head>

    <body style="background-color: #e5e4e0;">
        
    <div class="navvbarr">
            <nav class="navbar bg-transparent navbar-expand-lg">

            <a class="navbar-brand" href="#">LMS</a>

                <ul class="navbar-nav mr-auto d-flex flex-row">
                    <li class="nav-item active">
                        <a class="nav-link" href="HomePage.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="HomePage.php#services">Services</a>
                        <ul class="sub-menu" style="z-index: 100;">
                            <li><a class="nav-link" href="placehold.php">Place hold</a></li>
                            <li><a class="nav-link" href="booklist.php">See all books</a></li>
                            <li><a class="nav-link" href="seeHolds.php">See holds</a></li>
                            <li><a class="nav-link" href="seeCheckedOutBooks.php">See checked out books</a></li>
                            <li><a class="nav-link" href="seeOverdues">See overdue books</a></li>
                            <li><a class="nav-link" href="requestBook.php">Request a book</a></li>
                        </ul>

                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="HomePage.php#aboutus">About Us</a>
                    </li>

                </ul>
                <form class="form-inline d-flex flex-row-reverse" action="bookList.php" method="post">
                    <a href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:40px;"></a>
                    <button class="btn btn btn-outline-dark text-dark btn-sm" type="submit" name="submit">Search</button>
                    <input class="form-control form-control-sm mr-sm-2  border border-dark bg-transparent text-dark" name="title" type="text" placeholder="Search for a book">
                </form>
                </a>
            </nav>
        </div>

        <?php
       $PatronId=$_SESSION['PatronId'];

       $sql = "select * from LMS.patron where PatronId='$PatronId'";
       $result = $conn->query($sql);
       $row = $result->fetch_assoc();

       $PatronId = $row['PatronId'];
       $firstname = $row['FirstName'];
       $lastname = $row['LastName'];
       $username = $row['UserName'];
       $email = $row['Email'];
        ?>


        <div class="container light-style flex-grow-1 container-p-y" style="padding-bottom: 15px">
            <h4 class="font-weight-bold py-3 mb-1">
                Profile
            </h4>
            <div class="card overflow-hidden" style="min-height: 70vh;">
                <div class="row no-gutters row-bordered row-border-light">
                    <div class="col-md-3 pt-0">
                        <div class="list-group list-group-flush account-settings-links">
                            <a class="list-group-item list-group-item-action active" data-toggle="list" href="#account-general">Account</a>
                            <a class="list-group-item list-group-item-action" data-toggle="list" href="#account-change">Update Details</a>
                            <a class="list-group-item list-group-item-action" data-toggle="list" href="#account-change-password">Change Password</a>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="account-general">
                                <div class="pl-5 ml-5">
                                <div class="card-body media align-items-center">
                                    <img src="img/profile2.png" style="width:100px"
                                        class="d-block ui-w-80">
                                </div>
                                <hr class="border-light m-0">
                                <h6> Name: <?php echo $firstname . " " . $lastname; ?></h6>
                                <h6> Id: <?php echo $PatronId; ?></h6>
                                <h6> Username: <?php echo $username; ?></h6>
                                <h6> Email: <?php echo $email; ?></h6>
                                <div style="width:200px; margin:30px 0">
                                <a href="../logout.php" class="btn btn-custom">Log Out</a>
                                </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="account-change">
                                <div class="card-body media align-items-center">
                                </div>
                                <hr class="border-light m-0">
                                <form action="updateprofile.php" method="post">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label class="form-label">First Name</label>
                                            <input name="firstname" value="<?php echo $firstname ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Last Name</label>
                                            <input name="lastname" value="<?php echo $lastname ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Username</label>
                                            <input name="username" value="<?php echo $username ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Email</label>
                                            <input name="email" value="<?php echo $email ?>" type="text" class="form-control mb-1">
                                        </div>
                                        <input type="hidden" name="oldemail" value="<?php echo $email ?>">
                                        <input type="hidden" name="oldusername" value="<?php echo $username ?>">
                                        <div class="mx-auto" style="width:200px; margin:30px 0">
                                            <div>
                                                <button type="submit" name="submit" class="btn btn-custom">Save changes</button>
                                                <a href="#account-change" class="btn btn-custom">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>

                            <div class="tab-pane fade" id="account-change-password">
                                <form action="changePassword.php" method="post">
                                    <div class="card-body pb-2">
                                        <div class="form-group">
                                            <label class="form-label">Old password</label>
                                            <input name="oldpassword" type="password" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">New password</label>
                                            <input name="newpassword" type="password" class="form-control" required>
                                        </div>
                                        <div class="mx-auto" style="width:200px; margin:30px 0">
                                            <div>
                                                <button type="submit" name="submit" class="btn btn-custom">Save changes</button>
                                                <a href="profile.php" class="btn btn-custom">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer-custom text-white text-start" style="margin-top:50px; background-color: #23242a;">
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


        <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
        <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
        <script type="text/javascript">

        </script>
    </body>

    </html>
    
<?php


} else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>