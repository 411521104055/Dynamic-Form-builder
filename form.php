<?php
include("../config/db.php");

$form_id = $_GET['form_id'];

$form = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM forms WHERE id=$form_id")
);

$fields = mysqli_query(
    $conn,
    "SELECT * FROM form_fields WHERE form_id=$form_id ORDER BY sort_order"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $form['form_name']; ?></title>
</head>
<body>

<h2><?php echo $form['form_name']; ?></h2>

<form method="post" action="submit.php">

<input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

<?php while ($f = mysqli_fetch_assoc($fields)) { ?>

    <label><?php echo $f['label']; ?></label><br>

    <?php if ($f['type'] == 'text') { ?>
        <input type="text" name="field_<?php echo $f['id']; ?>" <?php if($f['required']) echo "required"; ?>>

    <?php } elseif ($f['type'] == 'textarea') { ?>
        <textarea name="field_<?php echo $f['id']; ?>"></textarea>

    <?php } elseif ($f['type'] == 'dropdown') { ?>

        <select name="field_<?php echo $f['id']; ?>">
            <?php
            $opts = mysqli_query(
                $conn,
                "SELECT * FROM field_options WHERE field_id=".$f['id']
            );
            while ($o = mysqli_fetch_assoc($opts)) {
                echo "<option>{$o['option_text']}</option>";
            }
            ?>
        </select>

    <?php } ?>

    <br><br>

<?php } ?>

<button type="submit">Submit</button>
</form>

</body>
</html>
