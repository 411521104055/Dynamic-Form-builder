<?php
include("../config/db.php");

if (isset($_POST['submit'])) {
    $name = $_POST['form_name'];
    mysqli_query($conn, "INSERT INTO forms (form_name) VALUES ('$name')");
    header("Location: create_form.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Form</title>
</head>
<body>

<h3>Create Form</h3>

<form method="post">
    <input type="text" name="form_name" placeholder="Form Name" required>
    <button type="submit" name="submit">Create</button>
</form>

<hr>

<h4>Existing Forms</h4>

<ul>
<?php
$result = mysqli_query($conn, "SELECT * FROM forms");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>
        {$row['form_name']} 
        - <a href='add_fields.php?form_id={$row['id']}'>Add Fields</a>
    </li>";
}
?>
</ul>

</body>
</html>
