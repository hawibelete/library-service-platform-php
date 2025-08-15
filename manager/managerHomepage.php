
<?php 
session_start();
if (isset($_SESSION['manager']) && !empty($_SESSION['manager'])) {
    ?>
      
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Librarian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous" />
    <link type="text/css" href="css/Managerstyles.css" rel="stylesheet" />
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet" />
    <link type="text/css" href="http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600"
        rel="stylesheet" />
    <style>
        .row {
            display: flex;
            justify-content: space-evenly;
            align-items: center;
        }

        .container-fluid {
            height: 79vh;
        }

        .content {
            height: 70vh;
        }

        .book-card {
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-body {
            padding: 10% 5%;
        }

        .content-head h1 {
            color: #515d61;
            text-shadow: 1px 1px 4px rgba(83, 81, 81, 0.6);
            margin: 20px 0 40px 0;
            font-weight: 800;
            color: #f84e03;
        }

        .btn-info {
            background-color: #8d98a060;
            border-color: #ffffff;
            color: #0c0c0cab;
            margin: 0 10px;
        }

        .btn-info:hover {
            background-color: #525252;
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .row .col-md-3 {
            margin-bottom: 20px;
        }

        .row .col-md-3 p {
            font-weight: 700;
            margin-top: 20px;
        }

        .row .col-md-3 img {
            transition: transform 0.3s ease;
        }

        .row .col-md-3:hover img {
            transform: scale(1.1);
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        body:hover {
            animation: backgroundChange 10s infinite;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand text-dark" href="#">LMS</a>
        <ul class="navbar-nav mr-auto d-flex flex-row">
            <li class="nav-item active">
                <a class="nav-link text-dark" href="managerHomepage.php">Home<span class="sr-only"> (current)</span></a>
            </li>
        </ul>
        <a class="form-inline d-flex flex-row-reverse mr-4" href="logout.php" class="btn btn-custom">Log Out</a>
    </nav>

    <div class="container-fluid">
        <div class="content mx-auto" style="background-color: #e5e4e0">
            <div class="book-card">
                <div class="content-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="reports.php" class="btn btn-info">
                                <img width="100px" src="img/reports.png" alt="View List Of Librarians" />
                                <p>Reports</p>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="librarian.php" class="btn btn-info">
                                <img width="100px" src="img/user.png" alt="Edit Librarian Details" />
                                <p>Librarians</p>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="lists.php" class="btn btn-info">
                                <img width="100px" src="img/list.png" alt="Remove Librarian" />
                                <p>Lists</p>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="seeRequests.php" class="btn btn-info">
                                <img width="100px" src="img/request.png" alt="Add New Librarian" />
                                <p>Requests</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <b class="copyright">&copy; 2024 Library Management System</b> All
            rights reserved.
        </div>
    </div>

    
</body>

</html>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>