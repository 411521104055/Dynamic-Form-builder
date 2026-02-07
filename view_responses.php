<?php
include("../config/db.php");

$form_id = $_GET['form_id'];

$responses = mysqli_query(
    $conn,
    "SELECT * FROM form_responses WHERE form_id=$form_id"
);
?>

<h2>Responses</h2>

<?php while ($r = mysqli_fetch_assoc($responses)) { ?>

    <h3>Submission ID: <?php echo $r['id']; ?></h3>

    <table border="1" cellpadding="5">
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>

        <?php
        $values = mysqli_query(
            $conn,
            "SELECT ff.label, frv.value
             FROM form_response_values frv
             JOIN form_fields ff ON frv.field_id = ff.id
             WHERE frv.response_id=".$r['id']
        );

        while ($v = mysqli_fetch_assoc($values)) {
            echo "<tr>
                    <td>{$v['label']}</td>
                    <td>{$v['value']}</td>
                  </tr>";
        }
        ?>
    </table>
    <br>

<?php } ?>
