<?php
include("../config/db.php");
$forms = mysqli_query($conn, "SELECT * FROM forms");
?>

<h2>Select Form</h2>

<ul>
<?php while ($f = mysqli_fetch_assoc($forms)) { ?>
    <li>
        <a href="view_responses.php?form_id=<?php echo $f['id']; ?>">
            <?php echo $f['form_name']; ?>
        </a>
    </li>
<?php } ?>
</ul>
