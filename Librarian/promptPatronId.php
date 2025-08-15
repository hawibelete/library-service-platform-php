
<?php 
session_start();
if (isset($_SESSION['LibrarianId']) && !empty($_SESSION['LibrarianId'])) {
    ?>
    
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patron ID Form</title>
</head>

<body>
    <div>
        <?php
        $bookid = $_GET['id1'];
        $condition = $_GET['c']; ?>
        <form method="post" action="acceptcheckout.php">
            <label for="patronId">Enter The Patron Number:</label>
            <input type="number" name="patronId" id="patronId">
            <input type="hidden" name="bookId" value="<?php echo $bookid ?>">
            <input type="hidden" name="condition" value="<?php echo $condition ?>">
            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>