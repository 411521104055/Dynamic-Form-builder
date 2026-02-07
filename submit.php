<?php
include("../config/db.php");

$form_id = $_POST['form_id'];
$user_id = 1; // dummy user

// save main response
mysqli_query(
    $conn,
    "INSERT INTO form_responses (form_id, user_id)
     VALUES ($form_id, $user_id)"
);

$response_id = mysqli_insert_id($conn);

// save each field value
foreach ($_POST as $key => $value) {

    if (strpos($key, 'field_') !== false) {
        $field_id = str_replace('field_', '', $key);

        mysqli_query(
            $conn,
            "INSERT INTO form_response_values (response_id, field_id, value)
             VALUES ($response_id, $field_id, '$value')"
        );
    }
}

echo "<h3>Form submitted successfully </h3>";
echo "<a href='forms.php'>Back to Forms</a>";
