<?php
include("../config/db.php");

$form_id = $_GET['form_id'];

if (isset($_POST['add'])) {
    $label = $_POST['label'];
    $type = $_POST['type'];
    $required = isset($_POST['required']) ? 1 : 0;

    mysqli_query(
        $conn,
        "INSERT INTO form_fields (form_id, label, type, required)
         VALUES ($form_id, '$label', '$type', $required)"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Fields</title>
</head>
<body>

<h3>Add Field</h3>

<form method="post">
    <input type="text" name="label" placeholder="Field Label" required>

    <select name="type">
        <option value="text">Text</option>
        <option value="textarea">Textarea</option>
        <option value="dropdown">Dropdown</option>
    </select>

    Required <input type="checkbox" name="required">

    <button type="submit" name="add">Add</button>
</form>

<hr>

<h4>Fields Added</h4>

<?php
$result = mysqli_query($conn, "SELECT * FROM form_fields WHERE form_id=$form_id");
while ($f = mysqli_fetch_assoc($result)) {
    echo $f['label'] . " (" . $f['type'] . ")";

    if ($f['type'] == 'dropdown') {
        echo " - <a href='add_options.php?field_id={$f['id']}'>Add Options</a>";
    }

    echo "<br>";
}
?>

</body>
</html>
