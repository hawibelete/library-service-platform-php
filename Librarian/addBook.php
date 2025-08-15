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
        <title>LMS</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
            integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link type="text/css" href="css/Librarianstyles.css" rel="stylesheet">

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
                    <a class="nav-link text-dark" href="books.php">Books</a>
                </li>
                <span class="navbar-text">
                    >
                </span>
                <li class="nav-item active">
                    <a class="nav-link text-dark" href="bookList.php">Add Book<span class="sr-only"> (current)</span></a>
                </li>
            </ul>
            <a class="form-inline d-flex flex-row-reverse mr-4" href="profile.php"><img src="img/profile2.png" alt="LMS" style="width:35px;"></a>
        </nav>
        <div class="container-fluid">
            <div>
                <div class="menuu">
                    <center>
                        <a href="bookList.php" class="btn btn-custom">All Books</a>
                        <a href="addBook.php" class="btn btn-custom">Add Book</a>
                        <a href="removeBook.php" class="btn btn-custom">Remove Book</a>
                        <a href="editBookDetails.php" class="btn btn-custom">Edit Book Details</a>
                    </center>
                </div>

                <div class="content mx-auto" style="background-color: #e5e4e0">

                    <div class="content-head" style="text-align:center;">
                        <i>
                            <h1>Add Book</h1>
                        </i>
                    </div>
                    <br>
                    <div class="content-body">

                        <form action="addBook.php" method="post">
                            <div class="form-group">
                                <label class="control-label" for="Title">
                                    <h6><b>Book Title*</b></h6>
                                </label>
                                <div>
                                    <input type="text" id="title" name="title" placeholder="Title"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="ISBN">
                                    <h6><b>ISBN</b></h6>
                                </label>
                                <div>
                                    <input type="number" id="ISBN" name="ISBN" placeholder="ISBN"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="Author">
                                    <h6><b>Author*</b></h6>
                                </label>
                                <div class="row">
                                    <div class="authormain col-md-9">
                                        <span class="row">
                                            <div class="col-md-6"><input type="text" id="author1FirstName" name="author1FirstName" class="form-control" placeholder="FirstName" required></div>
                                            <div class="col-md-6"><input type="text" id="author1LastName" name="author1LastName" class="form-control" placeholder="LastName" required></div>
                                        </span>
                                    </div>
                                    <div class="col-md-3"><button type="button" id="addAuthor" class="btn btn-secondary">Add Another Author</button></div>
                                    <!-- <input type="text" id="author2" name="author2" class="form-control" placeholder="Author2"><br>
                                <input type="text" id="author3" name="author3" class="form-control" placeholder="Author3"> -->
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="Publisher">
                                    <h6><b>Publisher</b></h6>
                                </label>
                                <div>
                                    <input type="text" id="publisher" name="publisher" placeholder="Publisher"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col">
                                        <label for="Year">
                                            <h6><b>Publication Year*</b></h6>
                                        </label>
                                        <input type="date" id="year" name="year" placeholder="Year"
                                            class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label for="Year">
                                            <h6><b>Edition</b></h6>
                                        </label>
                                        <input type="text" id="edition" name="edition" placeholder="Edition"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col">
                                        <label for="copies">
                                            <h6><b>Number of Copies*</b></h6>
                                        </label>
                                        <input type="number" id="copies" name="copies" placeholder="Number of Copies"
                                            class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label for="condition">
                                            <h6><b>Conditon</b></h6>
                                        </label>
                                        <input type="text" id="condition" name="condition" placeholder="Condition"
                                            class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="location">
                                            <h6><b>Location in the library</b></h6>
                                        </label>
                                        <input type="text" id="location" name="location" placeholder="Location"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col">
                                        <label for="type">
                                            <h6><b>Type*</b></h6>
                                        </label>
                                        <select id="type" name="type" class="form-control" required>
                                            <option selected disabled>Choose Type</option>
                                            <option value="reference">Reference</option>
                                            <option value="circulation">Circulation</option>
                                            <option value="archive">Archive</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label for="category">
                                            <h6><b>Category*</b></h6>
                                        </label>
                                        <div class="row">
                                            <div style="padding-right:0;" class="categorymain col-md-10"><input type="text" id="category1" name="category1" class="form-control" placeholder="category1" required></div>
                                            <div style="padding-left:0;" class="col-md-1"><button type="button" id="addCategory" class="btn btn-secondary">+</button></div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="genre">
                                            <h6><b>Genre*</b></h6>
                                        </label>
                                        <div class="row">
                                            <div style="padding-right:0;" class="genremain col-md-10"><input type="text" id="genre1" name="genre1" class="form-control" placeholder="genre1" required></div>
                                            <div style="padding-left:0;" class="col-md-1"><button type="button" id="addGenre" class="btn btn-secondary">+</button></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="callno">
                                    <h6><b>Call Number*</b></h6>
                                </label>
                                <div>
                                    <input type="text" id="callno" name="callno" placeholder="Call Number"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="description">
                                    <h6><b>Description</b></h6>
                                </label>
                                <div>
                                    <textarea class="form-control" rows="5" id="description" name="description"></textarea>
                                </div>
                            </div>
                            <div class="mx-auto" style="width:70px; margin-top:30px">
                                <div>
                                    <button type="submit" name="submit" class="btn btn-custom">Add Book</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!--/.content-->

            </div>
        </div>
        <!--/.container-->



        <div class="footer">
            <div class="container">
                <b class="copyright">&copy; 2024 XXXXXX Library </b>All rights reserved.
            </div>
        </div>


        <?php
        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $ISBN = $_POST['ISBN']; //check if the isbn is correct 10/13

            $length = strlen($ISBN);


            $sql1 = "select Title from lms.book where Title='$title'";
            $sql2 = "select ISBN from lms.book where ISBN='$ISBN'";
            $result = $conn->query($sql1);
            $row = $result->fetch_assoc();
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();
            if ($row) {
                echo "<script>alert('This Title is already registered.');</script>";
            } else if ($row2) {
                echo "<script>alert('This ISBN is already registered.');</script>";
            } else if (!($length == 10) && !($length == 13)) {
                echo "<script>alert('This ISBN should be 10 or 13 digits long.');</script>";
            } else {

                $author1FirstName = $_POST['author1FirstName'];
                $author1LastName = $_POST['author1LastName'];
                $publisher = $_POST['publisher'];
                $year = $_POST['year'];
                $edition = $_POST['edition'];
                $copies = $_POST['copies'];
                $condition = $_POST['condition'];
                $location = $_POST['location'];
                $category1 = $_POST['category1'];
                $genre1 = $_POST['genre1'];
                $type = $_POST['type'];
                $description = $_POST['description'];
                $callno = $_POST['callno'];
                if ($_POST['type'] == "" || $_POST['category1'] = "") {
                    echo "<script>alert('Choose Type or Category');</script>";
                } else {
                    try{
                    $sql1 = "insert into lms.book (ISBN,Title,Publisher,PublicationYear,Edition,Copies,Availability,ConditionOfBook,Location,Description,Type,DateAdded,CallNumber) values ('$ISBN','$title','$publisher','$year','$edition','$copies','$copies','$condition','$location','$description','$type',CURDATE(),'$callno')";

                    if ($conn->query($sql1) === TRUE) {

                        $sql2 = "select max(BookId) as x from LMS.book";
                        $result = $conn->query($sql2);
                        $row = $result->fetch_assoc();
                        $x = $row['x'];

                        $sql3 = "insert into LMS.author (BookId,FirstName,LastName) values ('$x','$author1FirstName','$author1LastName')";
                        $result = $conn->query($sql3);
                        if (isset($_POST['author2FirstName'])) {
                            $author2FirstName = $_POST['author2FirstName'];
                            $author2LastName = $_POST['author2LastName'];
                            $sql4 = "insert into LMS.author (BookId,FirstName,LastName) values('$x','$author2FirstName','$author2LastName')";
                            $result = $conn->query($sql4);
                        }
                        if (isset($_POST['author3FirstName'])) {
                            $author3FirstName = $_POST['author3FirstName'];
                            $author3LastName = $_POST['author3LastName'];
                            $sql5 = "insert into LMS.author (BookId,FirstName,LastName) values('$x','$author3FirstName','$author3LastName')";
                            $result = $conn->query($sql5);
                        }

                        $sql6 = "insert into LMS.category (BookId,CategoryName) values ('$x','$category1')";
                        $result = $conn->query($sql6);
                        if (isset($_POST['category2'])) {
                            $category2 = $_POST['category2'];
                            $sql7 = "insert into LMS.category (BookId,CategoryName) values('$x','$category2')";
                            $result = $conn->query($sql7);
                        }
                        if (isset($_POST['category3'])) {
                            $category3 = $_POST['category3'];
                            $sql8 = "insert into LMS.category (BookId,CategoryName) values('$x','$category3')";
                            $result = $conn->query($sql8);
                        }
                        if (isset($_POST['category4'])) {
                            $category4 = $_POST['category4'];
                            $sql9 = "insert into LMS.category (BookId,CategoryName) values('$x','$category4')";
                            $result = $conn->query($sql9);
                        }
                        // if(!empty($categories4))
                        // { $sql9="insert into LMS.category (BookId,categoryName) values('$x','$category4')";
                        // $result=$conn->query($sql9);}

                        $sql10 = "insert into LMS.genre (BookId,GenreName) values ('$x','$genre1')";
                        $result = $conn->query($sql10);
                        if (isset($_POST['genre2'])) {
                            $genre2 = $_POST['genre2'];
                            $sql11 = "insert into LMS.genre (BookId,GenreName) values('$x','$genre2')";
                            $result = $conn->query($sql11);
                        }
                        if (isset($_POST['genre3'])) {
                            $genre3 = $_POST['genre3'];
                            $sql12 = "insert into LMS.genre (BookId,GenreName) values('$x','$genre3')";
                            $result = $conn->query($sql12);
                        }
                        if (isset($_POST['genre4'])) {
                            $genre4 = $_POST['genre4'];
                            $sql13 = "insert into LMS.genre (BookId,GenreName) values('$x','$genre4')";
                            $result = $conn->query($sql13);
                        }

                        echo "<script>alert('Book Added Successfully');</script>";
                    } 
                    else { //echo $conn->error;
                        echo "<script>alert('Something Unexpected Happened Try Again');</script>";
                    } }catch (Exception $e) {
                        echo "<script>alert('Something went wrong. Please try again later.');</script>";
                    }
                }
            }
        }
        ?>
        <script>
            document.getElementById("addAuthor").addEventListener("click", function() {
                var authorCount = document.querySelectorAll('[id^="author"]').length;

                if (authorCount < 6) {

                    authorCount= authorCount/2;
                    var newSpan = document.createElement("span");
                    newSpan.className = "row";
                    var newDiv = document.createElement("div");
                    newDiv.className = "col-md-6";
                    var newDiv2 = document.createElement("div");
                    newDiv2.className = "col-md-6";
                    
                    var newAuthorInput = document.createElement("input");
                    var newAuthorInput2 = document.createElement("input");
                    newAuthorInput.type = "text";
                    newAuthorInput2.type = "text";
                    newAuthorInput.id = "author" + (authorCount + 1) + "FirstName";
                    newAuthorInput2.id = "author" + (authorCount + 1) + "LastName";
                    newAuthorInput.name = "author" + (authorCount + 1) + "FirstName";
                    newAuthorInput2.name = "author" + (authorCount + 1) + "LastName";
                    newAuthorInput.className = "form-control";
                    newAuthorInput2.className = "form-control";
                    newAuthorInput.placeholder = "author" + (authorCount + 1) + "'s FirstName";
                    newAuthorInput2.placeholder = "author" + (authorCount + 1) + "'s LastName";

                    newDiv.appendChild(newAuthorInput);
                    newDiv2.appendChild(newAuthorInput2);
                    
                    newSpan.appendChild(newDiv);
                    newSpan.appendChild(newDiv2);

                    
                    document.querySelector('.authormain').appendChild(newSpan);
                    //document.querySelector('.authormain').appendChild(lineBreak);
                } else {
                    alert("Maximum of 3 authors allowed.");
                }
            });

            document.getElementById("addCategory").addEventListener("click", function() {
                var categoryCount = document.querySelectorAll('[id^="category"]').length;

                if (categoryCount < 4) {
                    var newcategoryInput = document.createElement("input");
                    newcategoryInput.type = "text";
                    newcategoryInput.id = "category" + (categoryCount + 1);
                    newcategoryInput.name = "category" + (categoryCount + 1);
                    newcategoryInput.className = "form-control";
                    newcategoryInput.placeholder = "Category" + (categoryCount + 1);

                    var lineBreak = document.createElement("br");

                    document.querySelector('.categorymain').appendChild(newcategoryInput);
                    //document.querySelector('.authormain').appendChild(lineBreak);
                } else {
                    alert("Maximum of 4 categorys allowed.");
                }
            });
            document.getElementById("addGenre").addEventListener("click", function() {
                var genreCount = document.querySelectorAll('[id^="genre"]').length;

                if (genreCount < 4) {
                    var newgenreInput = document.createElement("input");
                    newgenreInput.type = "text";
                    newgenreInput.id = "genre" + (genreCount + 1);
                    newgenreInput.name = "genre" + (genreCount + 1);
                    newgenreInput.className = "form-control";
                    newgenreInput.placeholder = "genre" + (genreCount + 1);

                    var lineBreak = document.createElement("br");

                    document.querySelector('.genremain').appendChild(newgenreInput);
                    //document.querySelector('.authormain').appendChild(lineBreak);
                } else {
                    alert("Maximum of 4 genres allowed.");
                }
            });
        </script>

    </body>

    </html>
<?php } else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>