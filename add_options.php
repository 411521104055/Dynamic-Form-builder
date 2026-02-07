<?php
include("../config/db.php");

$field_id = $_GET['field_id'];

if (isset($_POST['save'])) {
    $option = $_POST['option'];
    mysqli_query(
        $conn,
        "INSERT INTO field_options (field_id, option_text)
         VALUES ($field_id, '$option')"
    );
}
?>

<h3>Add Options</h3>

<form method="post">
    <input type="text" name="option" placeholder="Option text" required>
    <button type="submit" name="save">Add</button>
</form>

<hr>

<h4>Options</h4>

<?php
$res = mysqli_query($conn, "SELECT * FROM field_options WHERE field_id=$field_id");
while ($o = mysqli_fetch_assoc($res)) {
    echo $o['option_text'] . "<br>";
}
?>
