<?php
session_start();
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

if (isset($_POST['submit'])) {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $cpass = $_POST['cpassword'];

    $sql = "SELECT Email FROM lms.patron WHERE Email = '$email'";
    $sql2 = "SELECT UserName FROM lms.patron WHERE UserName = '$username'";

    $result = mysqli_query($conn, $sql);
    $result2 = mysqli_query($conn, $sql2);

    if (mysqli_num_rows($result) > 0) {
        $error[] = 'Email already registered!';
    } else if (mysqli_num_rows($result2) > 0) {
        $error[] = 'Username is taken!';
    } else {
        if ($pass != $cpass) {
            $error[] = 'Passwords do not match!';
        } else {
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
            $sql3 = "INSERT INTO lms.patron (FirstName, LastName, Email, UserName, Password, DateAdded) VALUES ('$firstname', '$lastname', '$email', '$username', '$hashedPassword', CURDATE())";
            if (mysqli_query($conn, $sql3)) {
                $sql = "SELECT PatronId FROM lms.patron WHERE UserName = '$username'";

                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                
                $_SESSION['PatronId'] = $row['PatronId'];
                header('location: Patron/HomePage.php');
                exit;
            } else {
                $error[] = 'Something unexpected happened. Try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styles.css">
    <style>
            body {

                background-image: url('bookcollage2.png');
            }
        </style>
</head>


<body>
    <div class="container-fluid">
        <div class="content mx-auto">
            <div class="content-head" style="text-align:center;">
                <i>
               <b><h2 style="font-size: 1.6rem; font-family:cursive">Library Management System</h2><br>
                <h3 style="font-size: 1.5rem;">Register</h3></b> <br>
                </i>
            </div>
            <form action="register.php" method="post">
                <?php
                if (isset($error)) {
                    foreach ($error as $error) {
                        echo '<b><div class="header" style="background-color: rgb(255, 76, 76); text-align:center">' . $error . '</div></b>';
                    }
                }
                ?>

                <div class="form-group">
                    <label class="control-label" for="firstname">
                        <h6><b>First Name*</b></h6>
                    </label>
                    <div>
                        <input type="text" id="firstname" name="firstname" placeholder="first name"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label" for="lastname">
                        <h6><b>Last Name*</b></h6>
                    </label>
                    <div>
                        <input type="text" id="lastname" name="lastname" placeholder="last name"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label" for="email">
                        <h6><b>email*</b></h6>
                    </label>
                    <div>
                        <input type="email" id="email" name="email" placeholder="email"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label" for="username">
                        <h6><b>Username*</b></h6>
                    </label>
                    <div>
                        <input type="text" id="username" name="username" placeholder="Username"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label" for="password">
                        <h6><b>Password*</b></h6>
                    </label>
                    <div>
                        <input type="password" id="password" name="password" placeholder="Password"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label" for="cpassword">
                        <h6><b>Confirm Password*</b></h6>
                    </label>
                    <div>
                        <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password"
                            class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mx-auto" style="width:100px; margin-top:30px">
                    <div>
                        <button type="submit" name="submit" class="btn btn-custom">Register</button>
                    </div>
                </div>
                <br>
                <b>
                    <p style="text-align:center;">Already have an account?<a class="btn btn-custom btn-sm" style="margin-left: 20px;" href="login.php">Login</a></p>
                </b>
            </form>
        </div>
    </div>
</body>

</html>