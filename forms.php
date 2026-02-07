<?php
include("../config/db.php");
$forms = mysqli_query($conn, "SELECT * FROM forms");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Forms</title>
</head>
<body>

<h2>Select a Form</h2>

<ul>
<?php while ($f = mysqli_fetch_assoc($forms)) { ?>
    <li>
        <a href="form.php?form_id=<?php echo $f['id']; ?>">
            <?php echo $f['form_name']; ?>
        </a>
    </li>
<?php } ?>
</ul>

</body>
</html>
