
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
        $patronId = $_GET['id2'];
        $latefee = $_GET['lf']; 
        ?>
        <form method="post" action="acceptcheckin.php">
            <label for="patronId">Enter The Condition Of The Book When Returned:</label>
            <input type="text" name="condition" id="condition">
            <input type="hidden" name="bookId" value="<?php echo $bookid ?>">
            <input type="hidden" name="patronId" value="<?php echo $patronId ?>">
            <input type="hidden" name="latefee" value="<?php echo $latefee ?>">
            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>
<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    } ?>