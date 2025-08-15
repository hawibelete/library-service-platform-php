<?php
session_start();
$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";
$conn = mysqli_connect($dbservername, $dbusername, $dbpassword);
if (!$conn) {
    echo "Connected unsuccessfully";
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM lms.patron WHERE UserName = '$username'";
    $result = mysqli_query($conn, $sql);

    $sql2 = "SELECT * FROM lms.librarian WHERE UserName = '$username'";
    $result2 = mysqli_query($conn, $sql2);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $storedHashedPassword = $row['Password'];

        if (password_verify($pass, $storedHashedPassword)) {
            $_SESSION['PatronId'] = $row['PatronId'];
            header('location: Patron/HomePage.php');
            exit;
        } else {
            $error[] = 'Incorrect password';
        }
    } else if (mysqli_num_rows($result2) > 0) {
        $row2 = mysqli_fetch_assoc($result2);
        $storedHashedPassword2 = $row2['Password'];

        if (password_verify($pass, $storedHashedPassword2)) {
            $_SESSION['LibrarianId'] = $row2['LibrarianId'];
            header('location: Librarian/LibrarianHomepage.php');
            exit;
        } else {
            $error[] = 'Incorrect password';
        }
    } else if ($username === "manager" && $pass === "managerpassword") {
            $_SESSION['manager'] = "manager";
        header('location: Manager/ManagerHomepage.php');
        exit;
    } else {
        $error[] = 'User not found';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
    <div class="container">
        <div class="content mx-auto" style=" margin-top:70px;">
            <div class="content-head" style="text-align:center;">
               <b><h2 style="font-size: 1.6rem; font-family:cursive">Library Management System</h2><br>
                <h3 style="font-size: 1.5rem;">Login</h3></b> <br>
            </div>
            <form action="login.php" method="post">
                <?php
                if (isset($error)) {
                    foreach ($error as $error) {
                        echo '<b><div class="header" style="background-color: rgb(255, 76, 76); text-align:center">' . $error . '</div></b>';
                    }
                }
                ?>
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
                <div class="mx-auto" style="width:80px; margin-top:30px">
                    <div>
                        <button type="submit" name="submit" class="btn btn-custom">Login</button>
                    </div>
                </div><br>
                <b>
                    <p style="text-align:center;">Don't have an account?<a class="btn btn-custom btn-sm" style="margin-left: 20px;" href="register.php">Register</a></p>
                </b>
            </form>
        </div>
    </div>
</body>

</html>