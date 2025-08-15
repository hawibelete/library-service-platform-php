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
        <title>Profile</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

        <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">
    </head>

    <body style="background-color: #e5e4e0">
        <nav class="navbar navbar-expand-lg bg-transparent">

            <a class="navbar-brand text-dark" href="#">LMS</a>

            <ul class="navbar-nav mr-auto d-flex flex-row">

                <li class="nav-item">
                    <a class="nav-link text-dark" href="librarianHomepage.php">Home</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="profile.php">Profile<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
        </nav>

        <?php
        $LibrarianId = $_SESSION['LibrarianId'];
        $sql = "select * from LMS.librarian where LibrarianId='$LibrarianId'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $firstname = $row['FirstName'];
        $lastname = $row['LastName'];
        $email = $row['Email'];
        $username = $row['UserName'];
        $contact = $row['Contact'];
        ?>


        <div class="container light-style flex-grow-1 container-p-y">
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
                                <div class="card-body media align-items-center">
                                    <img src="img/profile2.png" style="width:100px"
                                        class="d-block ui-w-80">
                                </div>
                                <hr class="border-light m-0">
                                <h6> Name: <?php echo $firstname . " " . $lastname; ?></h6>
                                <h6> Id: <?php echo $LibrarianId; ?></h6>
                                <h6> Username: <?php echo $username; ?></h6>
                                <h6> Contact: <?php echo $contact; ?></h6>
                                <h6> Email: <?php echo $email; ?></h6>

                                <div style="width:200px; margin:30px 0">
                                <a href="../logout.php" class="btn btn-custom">Log Out</a>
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
                                            <label class="form-label">Phone Number</label>
                                            <input name="contact" value="<?php echo $contact ?>" type="tel" class="form-control">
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


        <div class="footer" style="margin-top: 40px; background-color: #e5e4e0;">
            <div class="container">
                <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
            </div>
        </div>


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